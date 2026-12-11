const API = "https://jsonplaceholder.typicode.com";

async function demo() {
    const controller = new AbortController();

    try {
        const request = fetch(`${API}/posts`, {
            signal: controller.signal
        });

        controller.abort();

        const response = await request;

        const posts = await response.json();

        console.log(posts);

    } catch (error) {
        if (error.name === "AbortError") {
            console.log("Request cancelled successfully");
        } else {
            console.error("Request failed:", error.message);
        }
    }
}

demo();