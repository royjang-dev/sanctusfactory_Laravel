import activity from '../data/activity.json';
import news from '../data/news.json';
import paperNews from '../data/paper-news.json';

/** Lists of posts that each get their own page. */
export const boards = {
    news: { posts: news, base: '/news/', title: 'News', nav: 'news' },
    papers: { posts: paperNews, base: '/publications/papers/', title: 'Papers', nav: 'publications.papers' },
    activity: { posts: activity, base: '/family/activity/', title: 'Activity', nav: 'family.activity' },
};

/** First picture of a post, else the thumbnail of its video. */
export const cover = (post) =>
    post.images?.[0] ?? post.html?.match(/<img[^>]+src="([^"]+)"/)?.[1] ?? (post.youtube ? `https://img.youtube.com/vi/${post.youtube}/hqdefault.jpg` : null);

export const postPaths = (board) =>
    board.posts.map((post, i) => ({ params: { id: String(post.id) }, props: { post, newer: board.posts[i - 1], older: board.posts[i + 1] } }));
