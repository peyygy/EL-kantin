<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KantinKu API - Digital School Canteen</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700" rel="stylesheet" />
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
                background: radial-gradient(circle at top left, #ffffff 0%, transparent 40%), linear-gradient(140deg, #efefef 0%, #dcdcdc 55%, #f6f6f6 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px;
                color: #111;
            }
            .container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 24px 52px rgba(0, 0, 0, 0.12);
                max-width: 900px;
                width: 100%;
                padding: 40px;
                border: 1px solid #d8d8d8;
            }
            .header {
                text-align: center;
                margin-bottom: 40px;
                border-bottom: 3px solid #202020;
                padding-bottom: 30px;
            }
            .header h1 {
                color: #101010;
                font-size: 2.5em;
                margin-bottom: 10px;
                text-transform: uppercase;
                letter-spacing: 0.02em;
            }
            .header p {
                color: #4a4a4a;
                font-size: 1.1em;
            }
            .status {
                background: linear-gradient(140deg, #090909 0%, #2d2d2d 55%, #565656 100%);
                color: white;
                padding: 20px;
                border-radius: 12px;
                margin-bottom: 30px;
                text-align: center;
            }
            .status h2 {
                margin-bottom: 10px;
            }
            .status p {
                font-size: 0.95em;
                opacity: 0.95;
            }
            .endpoints {
                margin-bottom: 30px;
            }
            .endpoints h3 {
                color: #111;
                margin-bottom: 20px;
                font-size: 1.5em;
            }
            .endpoint-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 15px;
            }
            .endpoint {
                background: #f2f2f2;
                border-left: 4px solid #222;
                padding: 15px;
                border-radius: 10px;
                transition: all 0.3s ease;
                border: 1px solid #d2d2d2;
            }
            .endpoint:hover {
                background: #e7e7e7;
                transform: translateX(5px);
            }
            .method {
                display: inline-block;
                padding: 4px 8px;
                border-radius: 4px;
                font-weight: bold;
                font-size: 0.85em;
                margin-right: 10px;
                color: white;
            }
            .get { background: #191919; }
            .post { background: #2f2f2f; }
            .put { background: #454545; }
            .delete { background: #5c5c5c; }
            .path {
                color: #222;
                font-family: 'Courier New', monospace;
                margin-top: 8px;
            }
            .links {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
                margin-top: 30px;
            }
            .btn {
                display: inline-block;
                padding: 12px 25px;
                background: linear-gradient(140deg, #101010 0%, #323232 100%);
                color: white;
                text-decoration: none;
                border-radius: 10px;
                font-weight: 600;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            .btn:hover {
                transform: scale(1.05);
                box-shadow: 0 7px 20px rgba(0, 0, 0, 0.24);
            }
            .btn-secondary {
                background: white;
                color: #202020;
                border-color: #202020;
            }
            .btn-secondary:hover {
                background: #202020;
                color: white;
            }
            .info-box {
                background: #f4f4f4;
                border-left: 4px solid #202020;
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 20px;
                border: 1px solid #dadada;
            }
            .info-box h4 {
                color: #111;
                margin-bottom: 10px;
            }
            .info-box p {
                color: #4a4a4a;
                line-height: 1.6;
            }
            code {
                background: #e0e0e0;
                padding: 2px 6px;
                border-radius: 3px;
                font-family: monospace;
            }
            @media (max-width: 600px) {
                .container {
                    padding: 20px;
                }
                .header h1 {
                    font-size: 1.8em;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>KantinKu API</h1>
                <p>Digital School Canteen Management System</p>
            </div>

            <div class="status">
                <h2>Server Running</h2>
                <p>Your KantinKu API backend is active and ready to accept requests</p>
            </div>

            <div class="info-box">
                <h4>Getting Started</h4>
                <p>The API is fully functional with 23 endpoints across 5 main modules. Use a REST client like Postman to test the endpoints, or check the documentation below.</p>
            </div>

            <div class="endpoints">
                <h3>Main API Endpoints</h3>
                <div class="endpoint-grid">
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/auth/register</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/auth/login</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/auth/logout</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/auth/me</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/auth/refresh</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/menus</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/menus</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/menus/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method put">PUT</span>
                        <div class="path">/api/menus/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method delete">DELETE</span>
                        <div class="path">/api/menus/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/orders</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/orders</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/orders/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method put">PUT</span>
                        <div class="path">/api/orders/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method delete">DELETE</span>
                        <div class="path">/api/orders/:id</div>
                    </div>
                    <div class="endpoint">
                        <span class="method get">GET</span>
                        <div class="path">/api/payments</div>
                    </div>
                    <div class="endpoint">
                        <span class="method post">POST</span>
                        <div class="path">/api/payments</div>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <h4>Authentication</h4>
                <p>All endpoints (except register/login) require JWT token authentication. Include the token in the Authorization header: <code>Authorization: Bearer &lt;token&gt;</code></p>
            </div>

            <div class="info-box">
                <h4>User Roles</h4>
                <p><strong>Siswa:</strong> Student - Place and cancel orders<br><strong>Admin Kantin:</strong> Canteen Admin - Manage menus and stock<br><strong>Super Admin:</strong> System Administrator - Full system access</p>
            </div>

            <div class="links">
                <a href="https://laravel.com/docs" target="_blank" class="btn">Laravel Docs</a>
                <a href="https://postman.com" target="_blank" class="btn btn-secondary">Test with Postman</a>
            </div>
        </div>
    </body>
</html>


