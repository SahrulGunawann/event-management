<?php


namespace Google\Service\Dfareporting;

class CreativeAssetId extends \Google\Model
{
  public const TYPE_IMAGE = 'IMAGE';
  public const TYPE_FLASH = 'FLASH';
  public const TYPE_VIDEO = 'VIDEO';
  public const TYPE_HTML = 'HTML';
  public const TYPE_HTML_IMAGE = 'HTML_IMAGE';
  public const TYPE_AUDIO = 'AUDIO';
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(CreativeAssetId::class, 'Google_Service_Dfareporting_CreativeAssetId');
