# Briefing Video Chat for Claude (online)

Create end-to-end encrypted [Briefing](https://brie.fi) video rooms (or chat rooms) from the conversation and invite people: Claude makes the room, puts the participant link into the email, calendar event or message it writes for you, and gives you the moderator link to join.

## What it does

The plugin connects Claude to the MCP server at `https://brie.fi/_mcp`. It has one tool, `create_room`, with the optional settings title, moderated (on by default), quantum-safe and chat only. Nothing to install, no account and no login. In claude.ai and Claude Desktop the same address also works as a custom connector under Settings > Connectors.

## Privacy

Everywhere else in Briefing the room link is made in your browser, and the server never learns the room secret. With this plugin the brie.fi server makes room name, secret and moderator key and sends both links back to Claude. It stores and logs none of them. Claude gets both links in its answer and is told to give the moderator link only to you, so the provider of the AI model sees them too.

If you want the moderator link to stay on your computer, use the local plugin [Briefing Video Chat](https://github.com/holtwick/briefing/tree/master/integrations/mcp) instead. It makes the links on your computer and hands Claude at most the participant link.

Links carry `?ref=mcp`, which the Briefing server counts per day, nothing else. New rooms are counted per IP address and minute in memory to limit misuse. Details are in the [Briefing privacy statement](https://brie.fi/ng/_privacy), section 3.11. What Claude does with the links is governed by Anthropic's privacy policy.

## Other assistants

The same address works as a custom connector in other assistants that accept remote MCP servers, for example ChatGPT (as an app in developer mode) or Le Chat.

## License

MIT, see [LICENSE](LICENSE).
