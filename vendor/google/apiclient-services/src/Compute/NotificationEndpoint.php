<?php


namespace Google\Service\Compute;

class NotificationEndpoint extends \Google\Model
{
  
  public $creationTimestamp;
  
  public $description;
  protected $grpcSettingsType = NotificationEndpointGrpcSettings::class;
  protected $grpcSettingsDataType = '';
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $region;
  
  public $selfLink;

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGrpcSettings(NotificationEndpointGrpcSettings $grpcSettings)
  {
    $this->grpcSettings = $grpcSettings;
  }
  
  public function getGrpcSettings()
  {
    return $this->grpcSettings;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(NotificationEndpoint::class, 'Google_Service_Compute_NotificationEndpoint');
