<?php
namespace App\Support;
use DOMDocument;
use DOMNode;
use DOMElement;
class KontenHtml
{
    public static function aman(?string $html): string
    {
        if (!$html) return '';
        $doc=new DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
        $body=$doc->getElementsByTagName('body')->item(0);
        return $body?self::anak($body):'';
    }
    private static function anak(DOMNode $node): string
    {
        $out='';
        foreach($node->childNodes as $n){
            if($n->nodeType===XML_TEXT_NODE){$out.=htmlspecialchars($n->nodeValue,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');continue;}
            if(!$n instanceof DOMElement)continue;
            $tag=strtolower($n->tagName);
            if(in_array($tag,['script','style','iframe','object','svg','math','template','figure','trix-attachment'],true))continue;
            if($tag==='br'){$out.='<br>';continue;}
            $inner=self::anak($n);
            $out.=in_array($tag,['div','p','h1','h2','h3','strong','b','em','i','del','s','ul','ol','li','blockquote','pre','code'],true)?'<'.$tag.'>'.$inner.'</'.$tag.'>':$inner;
        }
        return $out;
    }
}
