secret = "secret123"

import jwt
token = jwt.encode({"role":"admin"}, "secret123", algorithm="HS256")
print(token)
