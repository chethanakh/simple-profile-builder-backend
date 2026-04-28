export default {
  async fetch(request, env, ctx) {
    // 1. Parse the URL to get query parameters
    const url = new URL(request.url);
    const identifier = url.searchParams.get('identifier');

    // 2. If no identifier is provided, go straight to not found
    if (!identifier) {
      return Response.redirect("https://abc.com/notfound", 302);
    }

    try {
      // 3. Search the KV namespace (bound as env.redirect_rules)
      // The key is the unique ID, the value is the endpoint URL
      const targetEndpoint = await env.KV.get(identifier);
      if (targetEndpoint) {
        // 4. Redirect to the found endpoint
        // Use 302 (Found) for temporary or 301 (Moved Permanently)
        return Response.redirect(targetEndpoint, 302);
      } else {
        // 5. Identifier not in KV
        return Response.redirect("https://abc.com/notfound", 302);
      }
    } catch (e) {
      // Handle potential KV connection errors
      console.error(`KV Lookup Error: ${e.message}`);
      return Response.redirect("https://abc.com/notfound", 302);
    }
  },
};
