<?php


namespace Google\Service\Dataflow;

class SideInputInfo extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $kind;
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';
  
  public $tag;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(SideInputInfo::class, 'Google_Service_Dataflow_SideInputInfo');
