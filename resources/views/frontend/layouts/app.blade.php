<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kantor Camat Tanjung')</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Kantor Camat Tanjung')">
    <meta property="og:description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    
    <link rel="icon" type="image/png" href="{{ asset('/images/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('/images/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('/images/favicon.ico') }}" />
    @hasSection('meta_image')
        <meta property="og:image" content="@yield('meta_image')">
    @else
        <meta property="og:image" content="{{ asset('/images/favicon.ico') }}">
    @endif
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Kantor Camat Tanjung')">
    <meta property="twitter:description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    @hasSection('meta_image')
        <meta property="twitter:image" content="@yield('meta_image')">
    @else
        <meta property="twitter:image" content="{{ asset('/images/favicon.ico') }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind CSS Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                container: {
                    center: true,
                    padding: "2rem",
                    screens: {
                        "2xl": "1400px",
                    },
                },
                extend: {
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "hsl(var(--background))",
                        foreground: "hsl(var(--foreground))",
                        primary: {
                            DEFAULT: "hsl(var(--primary))",
                            foreground: "hsl(var(--primary-foreground))",
                        },
                        secondary: {
                            DEFAULT: "hsl(var(--secondary))",
                            foreground: "hsl(var(--secondary-foreground))",
                        },
                        destructive: {
                            DEFAULT: "hsl(var(--destructive))",
                            foreground: "hsl(var(--destructive-foreground))",
                        },
                        muted: {
                            DEFAULT: "hsl(var(--muted))",
                            foreground: "hsl(var(--muted-foreground))",
                        },
                        accent: {
                            DEFAULT: "hsl(var(--accent))",
                            foreground: "hsl(var(--accent-foreground))",
                        },
                        popover: {
                            DEFAULT: "hsl(var(--popover))",
                            foreground: "hsl(var(--popover-foreground))",
                        },
                        card: {
                            DEFAULT: "hsl(var(--card))",
                            foreground: "hsl(var(--card-foreground))",
                        },
                    },
                    borderRadius: {
                        lg: "var(--radius)",
                        md: "calc(var(--radius) - 2px)",
                        sm: "calc(var(--radius) - 4px)",
                    },
                    keyframes: {
                        "accordion-down": {
                            from: {
                                height: "0"
                            },
                            to: {
                                height: "var(--radix-accordion-content-height)"
                            },
                        },
                        "accordion-up": {
                            from: {
                                height: "var(--radix-accordion-content-height)"
                            },
                            to: {
                                height: "0"
                            },
                        },
                    },
                    animation: {
                        "accordion-down": "accordion-down 0.2s ease-out",
                        "accordion-up": "accordion-up 0.2s ease-out",
                    },
                },
            }
        }
    </script>

    <!-- Custom CSS -->
    <style>
        @layer base {
            :root {
                --background: 0 0% 100%;
                --foreground: 142 45% 15%;

                --card: 0 0% 100%;
                --card-foreground: 142 45% 15%;

                --popover: 0 0% 100%;
                --popover-foreground: 142 45% 15%;

                --primary: 142 65% 35%;
                --primary-foreground: 0 0% 100%;

                --secondary: 142 35% 92%;
                --secondary-foreground: 142 65% 25%;

                --muted: 142 20% 96%;
                --muted-foreground: 142 15% 45%;

                --accent: 142 55% 45%;
                --accent-foreground: 0 0% 100%;

                --destructive: 0 84.2% 60.2%;
                --destructive-foreground: 0 0% 100%;

                --border: 142 25% 88%;
                --input: 142 25% 88%;
                --ring: 142 65% 35%;

                --radius: 0.75rem;

                --gradient-primary: linear-gradient(135deg, hsl(142 65% 35%), hsl(142 55% 45%));
                --gradient-hero: linear-gradient(180deg, hsl(142 65% 35% / 0.95), hsl(142 55% 45% / 0.9));
                --shadow-elegant: 0 10px 40px -10px hsl(142 65% 35% / 0.25);
                --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .dark {
                --background: 142 45% 8%;
                --foreground: 142 20% 95%;

                --card: 142 40% 10%;
                --card-foreground: 142 20% 95%;

                --popover: 142 40% 10%;
                --popover-foreground: 142 20% 95%;

                --primary: 142 60% 50%;
                --primary-foreground: 0 0% 100%;

                --secondary: 142 35% 18%;
                --secondary-foreground: 142 20% 95%;

                --muted: 142 30% 15%;
                --muted-foreground: 142 15% 60%;

                --accent: 142 55% 45%;
                --accent-foreground: 0 0% 100%;

                --destructive: 0 62.8% 30.6%;
                --destructive-foreground: 0 0% 100%;

                --border: 142 30% 20%;
                --input: 142 30% 20%;
                --ring: 142 60% 50%;
            }
        }

        @layer base {
            * {
                @apply border-border;
            }

            body {
                @apply bg-background text-foreground;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-background font-sans text-foreground antialiased">
    <div class="min-h-screen">
        @include('frontend.includes.navbar')
        <main>
            @yield('content')
        </main>
        @include('frontend.includes.footer')
    </div>
</body>

</html>
