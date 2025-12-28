<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesLabel extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public $id;
  
  public $name;
  
  public $resourceName;
  
  public $status;
  protected $textLabelType = GoogleAdsSearchads360V0CommonTextLabel::class;
  protected $textLabelDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTextLabel(GoogleAdsSearchads360V0CommonTextLabel $textLabel)
  {
    $this->textLabel = $textLabel;
  }
  
  public function getTextLabel()
  {
    return $this->textLabel;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesLabel::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesLabel');
