import test from "node:test";
import assert from "node:assert/strict";
import {assessReleasePilot} from "../scripts/assess-release-pilot.mjs";

const expected = "a".repeat(40);
const other = "b".repeat(40);
const repo = {full_name: "Rastty/zaprazi-2"};
const refs = (main, dev) => main + "\trefs/heads/main\n" + dev + "\trefs/heads/dev";
function sample() {
  return {
    expectedSha: expected, localHead: expected, remoteRefs: refs(expected, expected),
    ciRun: {
      id: 100, run_attempt: 2, workflow_id: 376192098, path: ".github/workflows/ci.yml",
      head_sha: expected, head_branch: "main", event: "push",
      status: "completed", conclusion: "success", repository: repo, head_repository: repo,
    },
    ciJobs: [{name: "test", run_id: 100, run_attempt: 2, head_sha: expected, status: "completed", conclusion: "success"}],
  };
}

test("all exact evidence matches without granting permission to deploy", () => {
  assert.deepEqual(assessReleasePilot(sample()), {
    status: "dry_run_evidence_matches", commit: expected, ciRunId: 100, deployAuthorized: false,
  });
});

for (const [label, change, reason] of [
  ["missing full SHA", (s) => {s.expectedSha = "aaaa";}, /EXPECTED_FULL_SHA_REQUIRED/],
  ["matching refs at a different release", (s) => {s.expectedSha = other;}, /REFS_DO_NOT_MATCH_APPROVED_SHA/],
  ["dev moved", (s) => {s.remoteRefs = refs(expected, other);}, /PENDING_RELEASE_SYNC/],
  ["stale local checkout", (s) => {s.localHead = other;}, /PENDING_RELEASE_SYNC/],
  ["CI for another SHA", (s) => {s.ciRun.head_sha = other;}, /CANONICAL_EXACT_MAIN_CI_REQUIRED/],
  ["PR checks instead of post-merge checks", (s) => {s.ciRun.event = "pull_request";}, /CANONICAL_EXACT_MAIN_CI_REQUIRED/],
  ["fork CI", (s) => {s.ciRun.head_repository = {full_name: "fork/zaprazi-2"};}, /CANONICAL_EXACT_MAIN_CI_REQUIRED/],
  ["another workflow", (s) => {s.ciRun.workflow_id = 1;}, /CANONICAL_EXACT_MAIN_CI_REQUIRED/],
  ["an older run attempt", (s) => {s.ciJobs[0].run_attempt = 1;}, /EXACT_TEST_JOB_REQUIRED/],
  ["a job for a different SHA", (s) => {s.ciJobs[0].head_sha = other;}, /EXACT_TEST_JOB_REQUIRED/],
  ["a job from another run", (s) => {s.ciJobs[0].run_id = 101;}, /EXACT_TEST_JOB_REQUIRED/],
  ["ambiguous duplicate jobs", (s) => {s.ciJobs.push({...s.ciJobs[0]});}, /EXACT_TEST_JOB_REQUIRED/],
  ["a skipped test", (s) => {s.ciJobs[0].conclusion = "skipped";}, /EXACT_TEST_JOB_REQUIRED/],
]) {
  test("pilot rejects " + label, () => {
    const evidence = sample();
    change(evidence);
    assert.throws(() => assessReleasePilot(evidence), reason);
  });
}
