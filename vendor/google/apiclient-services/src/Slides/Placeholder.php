<?php


namespace Google\Service\Slides;

class Placeholder extends \Google\Model
{
  
  public const TYPE_NONE = 'NONE';
  
  public const TYPE_BODY = 'BODY';
  
  public const TYPE_CHART = 'CHART';
  
  public const TYPE_CLIP_ART = 'CLIP_ART';
  
  public const TYPE_CENTERED_TITLE = 'CENTERED_TITLE';
  
  public const TYPE_DIAGRAM = 'DIAGRAM';
  
  public const TYPE_DATE_AND_TIME = 'DATE_AND_TIME';
  
  public const TYPE_FOOTER = 'FOOTER';
  
  public const TYPE_HEADER = 'HEADER';
  
  public const TYPE_MEDIA = 'MEDIA';
  
  public const TYPE_OBJECT = 'OBJECT';
  
  public const TYPE_PICTURE = 'PICTURE';
  
  public const TYPE_SLIDE_NUMBER = 'SLIDE_NUMBER';
  
  public const TYPE_SUBTITLE = 'SUBTITLE';
  
  public const TYPE_TABLE = 'TABLE';
  
  public const TYPE_TITLE = 'TITLE';
  
  public const TYPE_SLIDE_IMAGE = 'SLIDE_IMAGE';
  
  public $index;
  
  public $parentObjectId;
  
  public $type;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setParentObjectId($parentObjectId)
  {
    $this->parentObjectId = $parentObjectId;
  }
  
  public function getParentObjectId()
  {
    return $this->parentObjectId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Placeholder::class, 'Google_Service_Slides_Placeholder');
