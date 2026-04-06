<?php

namespace App\Jobs;

use App\Book;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class RetreiveBookContentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public Book $book
    ) {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $response = Http::get("https://rak-buku-api.vercel.app/api/books/{$this->book->isbn}");

        $data = $response->json();
        if ($response->successful() && isset($data['data']['details']['table_of_contents'])) {
            $contents = $data['data']['details']['table_of_contents'];

            foreach ($contents as $content) {
                $this->book->bookContents()->create([
                    'label' => $content['label'] ?? null,
                    'title' => $content['title'],
                    'page_number' => $content['pagenum'] ?? null,
                ]);
            }
        } else {
            $this->book->bookContents()->create([
                'label' => null,
                'title' => 'Cover',
                'page_number' => 1,
            ]);
        }
    }
}
