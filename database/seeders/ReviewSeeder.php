<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // メールアドレス => id の対応表
        $userIds = User::pluck('id', 'email');

        // ISBN => [[投稿者のメール, 評価, コメント], ...]（11冊・合計32件）
        $reviews = [
            '9784101010014' => [ // 吾輩は猫である
                ['suzuki@example.com', 4, '猫の目から見た人間の描写がユーモラスで、何度も笑いました。'],
                ['tanaka@example.com', 3, '文体に慣れるまで時間がかかりましたが、後半は一気に読めました。'],
                ['sato@example.com', 5, '明治の知識人たちの会話が、今読んでも新鮮に感じられます。'],
            ],
            '9784422100524' => [ // 人を動かす
                ['yamada@example.com', 5, '相手の名前を覚えるという基本の大切さに改めて気づかされました。'],
                ['tanaka@example.com', 4, '実例が多くて読みやすく、職場ですぐに試せる内容でした。'],
                ['takahashi@example.com', 4, '批判しないことを意識するだけで、会話の雰囲気が変わりました。'],
            ],
            '9784873115658' => [ // リーダブルコード
                ['yamada@example.com', 5, '変数名の付け方の章は、新人研修で全員に読んでほしい内容です。'],
                ['suzuki@example.com', 5, 'コメントに何を書くべきかがはっきり分かりました。'],
                ['sato@example.com', 4, '例は他の言語が中心ですが、考え方はPHPでもそのまま使えます。'],
                ['takahashi@example.com', 5, '読み終えてから、コードレビューでの指摘が目に見えて減りました。'],
            ],
            '9784863940246' => [ // 7つの習慣
                ['suzuki@example.com', 4, '「重要だが緊急でないこと」に時間を使う意識が身につきました。'],
                ['tanaka@example.com', 5, '人生の優先順位を見直すきっかけになった一冊です。'],
                ['sato@example.com', 3, '分量が多く、一度読んだだけでは消化しきれませんでした。'],
            ],
            '9784101010021' => [ // 坊っちゃん
                ['yamada@example.com', 4, 'まっすぐすぎる主人公が痛快で、短いのですぐに読めます。'],
                ['sato@example.com', 5, '赤シャツや山嵐など、脇役の人物がとても魅力的でした。'],
                ['takahashi@example.com', 3, '学生時代より、大人になってから読んだほうが楽しめました。'],
            ],
            '9784309226712' => [ // サピエンス全史
                ['yamada@example.com', 5, '虚構を信じる力が人類を発展させたという視点に驚きました。'],
                ['suzuki@example.com', 4, '上下巻と長めですが、章ごとに区切って読みやすい構成です。'],
                ['tanaka@example.com', 4, '農業革命が必ずしも人を幸せにしなかったという話が印象的でした。'],
            ],
            '9784048930598' => [ // Clean Code
                ['suzuki@example.com', 4, '関数は小さく一つのことだけをする、という原則を徹底したくなります。'],
                ['tanaka@example.com', 5, 'リファクタリングの具体例が多く、手を動かしながら読みました。'],
                ['sato@example.com', 4, 'Javaの例が中心ですが、PHPでも十分に応用できる内容です。'],
                ['takahashi@example.com', 3, '内容は良いものの、翻訳が少し読みにくい箇所がありました。'],
            ],
            '9784478025819' => [ // 嫌われる勇気
                ['yamada@example.com', 4, '「課題の分離」という考え方で、人間関係の悩みが軽くなりました。'],
                ['takahashi@example.com', 5, '対話形式なので、心理学の本なのにすらすら読めました。'],
            ],
            '9784163902302' => [ // 火花
                ['tanaka@example.com', 4, '芸人の世界の厳しさと、二人の不器用な関係が心に残りました。'],
                ['sato@example.com', 3, '淡々とした文章で、好みが分かれそうな作品だと感じました。'],
            ],
            '9784822289607' => [ // FACTFULNESS
                ['yamada@example.com', 5, 'ニュースから受ける印象と実際のデータの差に何度も驚きました。'],
                ['suzuki@example.com', 5, '冒頭のクイズで、自分の思い込みの強さを思い知らされました。'],
                ['takahashi@example.com', 4, '数字の見方が変わり、仕事の資料作りにも役立っています。'],
            ],
            '9784822251468' => [ // コンテナ物語
                ['suzuki@example.com', 4, '箱一つで物流と世界経済が変わった歴史が面白かったです。'],
                ['tanaka@example.com', 3, '専門的な話が続く章もあり、読み切るのに時間がかかりました。'],
            ],
        ];

        foreach ($reviews as $isbn => $bookReviews) {
            $book = Book::where('isbn', $isbn)->firstOrFail();

            foreach ($bookReviews as [$email, $rating, $comment]) {
                Review::create([
                    'user_id' => $userIds[$email],
                    'book_id' => $book->id,
                    'rating' => $rating,
                    'comment' => $comment,
                ]);
            }
        }
    }
}
