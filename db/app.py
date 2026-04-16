import os

from flask import Flask


app = Flask(__name__)
flag = os.environ.get("LAB_FLAG", "FLAG{pivoted_to_the_internal_panel}")


@app.route("/")
def index():
    return f"""
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>DB Admin Portal</title>
      <style>
        body {{ font-family: sans-serif; max-width: 760px; margin: 48px auto; padding: 0 20px; }}
        code, pre {{ background: #111; color: #d7ffd7; padding: 16px; display: block; overflow: auto; }}
      </style>
    </head>
    <body>
      <h1>Internal Admin Portal</h1>
      <p>This panel is bound to localhost only.</p>
      <pre>{flag}</pre>
    </body>
    </html>
    """


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000)