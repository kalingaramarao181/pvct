# PVCT backend tests

Integration tests should target a disposable database, never the active `pvct` database. Required authentication cases include valid login, invalid password, inactive user, expired session, revoked refresh token, rotation, and unauthorized protected route.
