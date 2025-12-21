<?php


namespace Google\Service\Compute;

class License extends \Google\Collection
{
  protected $collection_key = 'requiredCoattachedLicenses';
  
  public $allowedReplacementLicenses;
  
  public $appendableToDisk;
  
  public $chargesUseFee;
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $incompatibleLicenses;
  
  public $kind;
  
  public $licenseCode;
  protected $minimumRetentionType = Duration::class;
  protected $minimumRetentionDataType = '';
  
  public $multiTenantOnly;
  
  public $name;
  
  public $osLicense;
  
  public $removableFromDisk;
  
  public $requiredCoattachedLicenses;
  protected $resourceRequirementsType = LicenseResourceRequirements::class;
  protected $resourceRequirementsDataType = '';
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $soleTenantOnly;
  
  public $transferable;
  
  public $updateTimestamp;

  
  public function setAllowedReplacementLicenses($allowedReplacementLicenses)
  {
    $this->allowedReplacementLicenses = $allowedReplacementLicenses;
  }
  
  public function getAllowedReplacementLicenses()
  {
    return $this->allowedReplacementLicenses;
  }
  
  public function setAppendableToDisk($appendableToDisk)
  {
    $this->appendableToDisk = $appendableToDisk;
  }
  
  public function getAppendableToDisk()
  {
    return $this->appendableToDisk;
  }
  
  public function setChargesUseFee($chargesUseFee)
  {
    $this->chargesUseFee = $chargesUseFee;
  }
  
  public function getChargesUseFee()
  {
    return $this->chargesUseFee;
  }
  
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
  
  public function setIncompatibleLicenses($incompatibleLicenses)
  {
    $this->incompatibleLicenses = $incompatibleLicenses;
  }
  
  public function getIncompatibleLicenses()
  {
    return $this->incompatibleLicenses;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLicenseCode($licenseCode)
  {
    $this->licenseCode = $licenseCode;
  }
  
  public function getLicenseCode()
  {
    return $this->licenseCode;
  }
  
  public function setMinimumRetention(Duration $minimumRetention)
  {
    $this->minimumRetention = $minimumRetention;
  }
  
  public function getMinimumRetention()
  {
    return $this->minimumRetention;
  }
  
  public function setMultiTenantOnly($multiTenantOnly)
  {
    $this->multiTenantOnly = $multiTenantOnly;
  }
  
  public function getMultiTenantOnly()
  {
    return $this->multiTenantOnly;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsLicense($osLicense)
  {
    $this->osLicense = $osLicense;
  }
  
  public function getOsLicense()
  {
    return $this->osLicense;
  }
  
  public function setRemovableFromDisk($removableFromDisk)
  {
    $this->removableFromDisk = $removableFromDisk;
  }
  
  public function getRemovableFromDisk()
  {
    return $this->removableFromDisk;
  }
  
  public function setRequiredCoattachedLicenses($requiredCoattachedLicenses)
  {
    $this->requiredCoattachedLicenses = $requiredCoattachedLicenses;
  }
  
  public function getRequiredCoattachedLicenses()
  {
    return $this->requiredCoattachedLicenses;
  }
  
  public function setResourceRequirements(LicenseResourceRequirements $resourceRequirements)
  {
    $this->resourceRequirements = $resourceRequirements;
  }
  
  public function getResourceRequirements()
  {
    return $this->resourceRequirements;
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
  
  public function setSoleTenantOnly($soleTenantOnly)
  {
    $this->soleTenantOnly = $soleTenantOnly;
  }
  
  public function getSoleTenantOnly()
  {
    return $this->soleTenantOnly;
  }
  
  public function setTransferable($transferable)
  {
    $this->transferable = $transferable;
  }
  
  public function getTransferable()
  {
    return $this->transferable;
  }
  
  public function setUpdateTimestamp($updateTimestamp)
  {
    $this->updateTimestamp = $updateTimestamp;
  }
  
  public function getUpdateTimestamp()
  {
    return $this->updateTimestamp;
  }
}


class_alias(License::class, 'Google_Service_Compute_License');
