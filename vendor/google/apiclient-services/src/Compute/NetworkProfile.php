<?php


namespace Google\Service\Compute;

class NetworkProfile extends \Google\Model
{
  
  public $creationTimestamp;
  
  public $description;
  protected $featuresType = NetworkProfileNetworkFeatures::class;
  protected $featuresDataType = '';
  
  public $id;
  
  public $kind;
  protected $locationType = NetworkProfileLocation::class;
  protected $locationDataType = '';
  
  public $name;
  protected $profileTypeType = NetworkProfileProfileType::class;
  protected $profileTypeDataType = '';
  
  public $selfLink;
  
  public $selfLinkWithId;

  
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
  
  public function setFeatures(NetworkProfileNetworkFeatures $features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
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
  
  public function setLocation(NetworkProfileLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfileType(NetworkProfileProfileType $profileType)
  {
    $this->profileType = $profileType;
  }
  
  public function getProfileType()
  {
    return $this->profileType;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
}


class_alias(NetworkProfile::class, 'Google_Service_Compute_NetworkProfile');
