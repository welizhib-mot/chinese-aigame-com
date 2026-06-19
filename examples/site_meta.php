<?php

/**
 * SiteMeta - 站点元信息管理
 * 
 * 提供一个简单的站点元信息存储和描述文本生成功能。
 */

class SiteMeta
{
    private array $siteData = [];

    public function __construct(array $config = [])
    {
        $this->siteData = $config ?: $this->getDefaultData();
    }

    private function getDefaultData(): array
    {
        return [
            'name'        => '爱游戏体育',
            'url'         => 'https://chinese-aigame.com',
            'description' => '专业体育资讯平台，提供最新赛事报道与深度分析',
            'keywords'    => ['爱游戏体育', '体育新闻', '赛事分析', '运动资讯'],
            'language'    => 'zh-CN',
            'author'      => 'SiteMeta Team',
            'version'     => '1.0.0',
            'updated'     => '2025-03-26',
        ];
    }

    /**
     * 获取完整站点元信息
     */
    public function getAll(): array
    {
        return $this->siteData;
    }

    /**
     * 获取单个字段
     */
    public function get(string $key, $default = null)
    {
        return $this->siteData[$key] ?? $default;
    }

    /**
     * 生成短描述文本（用于页面标题或摘要）
     * 
     * @param int $maxLength 最大字符数
     * @param string $separator 分隔符
     * @return string
     */
    public function generateShortDescription(int $maxLength = 100, string $separator = ' | '): string
    {
        $name = $this->get('name', '');
        $desc = $this->get('description', '');
        $keywords = $this->get('keywords', []);

        $parts = array_filter([$name, $desc]);
        $base = implode($separator, $parts);

        // 如果基础描述太长，截断
        if (mb_strlen($base) > $maxLength) {
            $base = mb_substr($base, 0, $maxLength - 3) . '...';
        }

        // 附加关键词（如果空间允许）
        if (!empty($keywords)) {
            $kwStr = implode(', ', $keywords);
            $remain = $maxLength - mb_strlen($base) - mb_strlen($separator);
            if ($remain > 5) {
                if (mb_strlen($kwStr) > $remain) {
                    $kwStr = mb_substr($kwStr, 0, $remain - 3) . '...';
                }
                $base .= $separator . $kwStr;
            }
        }

        return $base;
    }

    /**
     * 生成SEO友好的meta标签字符串（HTML）
     */
    public function generateMetaTags(): string
    {
        $tags = [];

        $tags[] = '<meta charset="' . htmlspecialchars($this->get('language', 'UTF-8'), ENT_QUOTES, 'UTF-8') . '">';
        $tags[] = '<meta name="description" content="' . htmlspecialchars($this->generateShortDescription(160, ' - '), ENT_QUOTES, 'UTF-8') . '">';

        $keywords = $this->get('keywords', []);
        if (!empty($keywords)) {
            $kwStr = implode(', ', $keywords);
            $tags[] = '<meta name="keywords" content="' . htmlspecialchars($kwStr, ENT_QUOTES, 'UTF-8') . '">';
        }

        $tags[] = '<meta name="author" content="' . htmlspecialchars($this->get('author', ''), ENT_QUOTES, 'UTF-8') . '">';
        $tags[] = '<meta name="viewport" content="width=device-width, initial-scale=1.0">';

        return implode("\n", $tags) . "\n";
    }

    /**
     * 导出为关联数组（用于模板或API）
     */
    public function toArray(): array
    {
        return [
            'name'        => $this->get('name'),
            'url'         => $this->get('url'),
            'description' => $this->get('description'),
            'short_desc'  => $this->generateShortDescription(),
            'keywords'    => $this->get('keywords'),
            'meta_tags'   => $this->generateMetaTags(),
        ];
    }
}

// ---------- 使用示例 ----------
$meta = new SiteMeta();

// 自定义配置（可覆盖默认）
$customMeta = new SiteMeta([
    'name'        => '爱游戏体育',
    'url'         => 'https://chinese-aigame.com',
    'description' => '最前沿的体育赛事报道与互动社区',
    'keywords'    => ['爱游戏体育', '赛事直播', '体育社区', '运动装备'],
    'language'    => 'zh-CN',
    'author'      => 'GameSports Inc.',
    'version'     => '2.1.0',
    'updated'     => '2025-03-26',
]);

// 生成简短描述
echo $customMeta->generateShortDescription(80, ' - ') . "\n";

// 输出所有元信息
print_r($customMeta->toArray());