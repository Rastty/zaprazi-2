import {verifyDeployRefs} from "./check-deploy-ref-sync.mjs";

const SHA = /^[a-f0-9]{40}$/;
const REPO = "Rastty/zaprazi-2";
const WORKFLOW_ID = 376192098;

function insist(condition, reason) {
  if (!condition) throw new Error(reason);
}

/**
 * Evaluate supplied readback for an explicitly selected release. No network,
 * checkout, ref update, credential access, or WordPress operation. Evidence
 * must be fetched from GitHub by the caller, not from a PR or user manifest.
 * A pass does not authorize or perform deployment.
 */
export function assessReleasePilot({expectedSha, remoteRefs, localHead, ciRun, ciJobs}) {
  insist(typeof expectedSha === "string" && SHA.test(expectedSha), "EXPECTED_FULL_SHA_REQUIRED");
  const refs = verifyDeployRefs(remoteRefs, localHead);
  insist(refs.commit === expectedSha, "REFS_DO_NOT_MATCH_APPROVED_SHA");
  insist(
    ciRun?.repository?.full_name === REPO &&
    ciRun?.head_repository?.full_name === REPO &&
    ciRun.head_sha === expectedSha &&
    ciRun.head_branch === "main" &&
    ciRun.event === "push" &&
    ciRun.workflow_id === WORKFLOW_ID &&
    ciRun.path === ".github/workflows/ci.yml" &&
    Number.isSafeInteger(ciRun.id) && ciRun.id > 0 &&
    Number.isSafeInteger(ciRun.run_attempt) && ciRun.run_attempt > 0 &&
    ciRun.status === "completed" &&
    ciRun.conclusion === "success",
    "CANONICAL_EXACT_MAIN_CI_REQUIRED"
  );
  insist(Array.isArray(ciJobs), "EXACT_TEST_JOB_REQUIRED");
  const tests = ciJobs.filter((job) => job?.name === "test");
  const test = tests[0];
  insist(
    tests.length === 1 &&
    test.run_id === ciRun.id &&
    test.head_sha === expectedSha &&
    test.run_attempt === ciRun.run_attempt &&
    test.status === "completed" &&
    test.conclusion === "success",
    "EXACT_TEST_JOB_REQUIRED"
  );
  return {status: "dry_run_evidence_matches", commit: expectedSha, ciRunId: ciRun.id, deployAuthorized: false};
}
