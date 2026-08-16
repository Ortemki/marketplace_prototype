export async function withMinimumDelay(task, minimumMs = 280) {
  const startedAt = Date.now();
  const result = await task();
  const elapsed = Date.now() - startedAt;

  if (elapsed < minimumMs) {
    await new Promise((resolve) => {
      window.setTimeout(resolve, minimumMs - elapsed);
    });
  }

  return result;
}
