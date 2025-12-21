<?php


namespace Google\Service\Compute;

class LicenseCode extends \Google\Collection
{
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_RESTRICTED = 'RESTRICTED';
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_TERMINATED = 'TERMINATED';
  protected $collection_key = 'licenseAlias';
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $kind;
  protected $licenseAliasType = LicenseCodeLicenseAlias::class;
  protected $licenseAliasDataType = 'array';
  
  public $name;
  
  public $selfLink;
  
  public $state;
  
  public $transferable;

  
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
  
  public function setLicenseAlias($licenseAlias)
  {
    $this->licenseAlias = $licenseAlias;
  }
  
  public function getLicenseAlias()
  {
    return $this->licenseAlias;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTransferable($transferable)
  {
    $this->transferable = $transferable;
  }
  
  public function getTransferable()
  {
    return $this->transferable;
  }
}


class_alias(LicenseCode::class, 'Google_Service_Compute_LicenseCode');
