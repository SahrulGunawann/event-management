<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1ServicePerimeter extends \Google\Model
{
  
  public const PERIMETER_TYPE_PERIMETER_TYPE_REGULAR = 'PERIMETER_TYPE_REGULAR';
  
  public const PERIMETER_TYPE_PERIMETER_TYPE_BRIDGE = 'PERIMETER_TYPE_BRIDGE';
  
  public $description;
  
  public $etag;
  
  public $name;
  
  public $perimeterType;
  protected $specType = GoogleIdentityAccesscontextmanagerV1ServicePerimeterConfig::class;
  protected $specDataType = '';
  protected $statusType = GoogleIdentityAccesscontextmanagerV1ServicePerimeterConfig::class;
  protected $statusDataType = '';
  
  public $title;
  
  public $useExplicitDryRunSpec;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPerimeterType($perimeterType)
  {
    $this->perimeterType = $perimeterType;
  }
  
  public function getPerimeterType()
  {
    return $this->perimeterType;
  }
  
  public function setSpec(GoogleIdentityAccesscontextmanagerV1ServicePerimeterConfig $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setStatus(GoogleIdentityAccesscontextmanagerV1ServicePerimeterConfig $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUseExplicitDryRunSpec($useExplicitDryRunSpec)
  {
    $this->useExplicitDryRunSpec = $useExplicitDryRunSpec;
  }
  
  public function getUseExplicitDryRunSpec()
  {
    return $this->useExplicitDryRunSpec;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1ServicePerimeter::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1ServicePerimeter');
