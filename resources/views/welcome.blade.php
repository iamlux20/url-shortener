<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen flex flex-col bg-[#FDFDFC] text-[#1b1b18] antialiased dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
    <div class="relative isolate flex flex-col flex-1 overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 left-1/2 h-[28rem] w-[28rem] -translate-x-1/2 rounded-full bg-gradient-to-tr from-[#F53003]/25 via-purple-500/10 to-sky-500/15 blur-3xl dark:from-[#F61500]/20 dark:via-purple-500/10 dark:to-sky-500/10"></div>
        </div>

        <header class="mx-auto flex w-full max-w-5xl items-center justify-between px-6 py-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-semibold tracking-tight">
                <span>{{ config('app.name', 'Shortener') }}</span>
            </a>
        </header>

        <main class="flex flex-1 justify-center px-6 py-14">
            <div class="w-full max-w-lg">
                <section class="space-y-4">

                    <h1 class="text-center  font-semibold tracking-tight text-gray-900 dark:text-white sm:text-2xl">
                        Shorten long links into clean, shareable URLs.
                    </h1>

                    <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-600 dark:bg-[#161615]">
                        <form id="shorten-form" class="space-y-3">
                            @csrf
                            <label for="url" class="block text-sm font-medium text-gray-900 dark:text-gray-100">Long URL</label>
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-stretch">
                                <input id="url" name="url" type="url" required inputmode="url" autocomplete="url" placeholder="https://example.com/some/very/long/link"
                                    class="w-full flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:border-blue-300 focus:ring ring-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:focus:border-blue-800" />
                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-md bg-[#1b1b18] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-black active:bg-gray-800 dark:bg-white dark:text-[#0a0a0a] dark:hover:bg-[#eeeeec]">
                                    Shorten
                                </button>
                            </div>
                            <p id="url-error" class="hidden text-sm text-[#f53003] dark:text-[#FF4433]"></p>
                        </form>

                        <div id="short-result" class="hidden mt-4 rounded-lg border border-gray-200 bg-gray-100 p-4 text-sm dark:border-gray-600 dark:bg-gray-900">
                            <p class="font-medium text-gray-900 dark:text-gray-100">Your short link</p>
                            <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <a id="short-link" target="_blank" href="#" class="break-all font-semibold text-gray-900 underline underline-offset-4 dark:text-white"></a>
                                <button id="copy-btn" type="button"
                                    class="rounded-md border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-900 shadow-sm hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700">
                                    Copy
                                </button>
                            </div>
                        </div>
                    </div>

                </section>
            </div>

            <footer class="absolute bottom-4 left-0 right-0 text-center text-xs text-gray-500 dark:text-gray-400">
                <p>Built with Laravel.</p>
            </footer>
        </main>
    </div>

    <script>
        const form = document.getElementById('shorten-form');
        const result = document.getElementById('short-result');
        const shortLink = document.getElementById('short-link');
        const copyBtn = document.getElementById('copy-btn');
        const urlError = document.getElementById('url-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            urlError.classList.add('hidden');
            result.classList.add('hidden');

            const res = await fetch('{{ route('link.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('[name=_token]').value,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    url: document.getElementById('url').value
                }),
            });

            const data = await res.json();

            if (!res.ok) {
                urlError.textContent = data.errors?.url?.[0] ?? 'Something went wrong.';
                urlError.classList.remove('hidden');
                return;
            }

            shortLink.href = data.shortUrl;
            shortLink.textContent = data.shortUrl;
            result.classList.remove('hidden');
        });

        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(shortLink.href);
                const prev = copyBtn.textContent;
                copyBtn.textContent = 'Copied';
                setTimeout(() => (copyBtn.textContent = prev), 1200);
            } catch {
                window.prompt('Copy this link:', shortLink.href);
            }
        });
    </script>
</body>

</html>
