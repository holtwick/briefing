# Briefing MCP server on brie.fi

Listings for the remote MCP server at `https://brie.fi/_mcp`, separate from the local MCP server in [../mcp](../mcp/README.md). The server itself is the `connect` plugin of the full edition (`plugins-pro/connect`, switch `CONNECT__MCP`), so there is no code here, only what the directories need:

- [server.json](server.json): entry `io.github.holtwick/briefing-online` in the [MCP Registry](https://registry.modelcontextprotocol.io), `remotes` only.
- [plugin/](plugin/): plugin bundle `briefing-video-chat-online` for the Claude directory, `.mcp.json` with `type: http`. Icon in `.claude-plugin/icon.png`, where the directory validation looks for it.

Two entries on purpose (decision of 2026-12-07, [briefing-pro#171](https://z-gitea.holtwick.de/holtwick/briefing-pro/issues/171)): with package and URL in one entry, "moderator links stay local" would no longer hold, and the client, not the user, would pick the way. The local entry `io.github.holtwick/briefing` and its plugin stay as they are.

## Privacy

Here the server makes name, secret and moderator key and sends both links to the assistant, storing nothing. That is the documented exception in `PRINCIPLES.md` 14 and section 3.11 of the privacy statement. Listing texts say so plainly and point to the local server for anyone who wants the moderator link to stay on their computer.

## Release

The URL never changes (ChatGPT allows a change only through support). A new version is only needed when a listing text changes.

1. Bump `version` in [server.json](server.json) and [plugin/.claude-plugin/plugin.json](plugin/.claude-plugin/plugin.json). `claude plugin validate plugin` and `mcp-publisher validate server.json`.
2. `pnpm briefing:integrations:publish`, then commit and push in the public repo.
3. MCP Registry, while `https://brie.fi/_mcp` answers: `mcp-publisher login github` (as holtwick), then `mcp-publisher publish` from this folder.
4. Claude directory: in the [developer portal](https://claude.ai/directory/manage) "Submit new", "Plugin bundle", repository `holtwick/briefing`, folder `integrations/mcp-online/plugin`, "Validate", then submit. GitHub has to be connected in the Claude organization first. A remote server needs no Verified organization.
