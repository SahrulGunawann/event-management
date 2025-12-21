<?php


namespace Google\Service\VMMigrationService;

class DiskImageTargetDetails extends \Google\Collection
{
  protected $collection_key = 'additionalLicenses';
  
  public $additionalLicenses;
  protected $dataDiskImageImportType = DataDiskImageImport::class;
  protected $dataDiskImageImportDataType = '';
  
  public $description;
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $familyName;
  
  public $imageName;
  
  public $labels;
  protected $osAdaptationParametersType = ImageImportOsAdaptationParameters::class;
  protected $osAdaptationParametersDataType = '';
  
  public $singleRegionStorage;
  
  public $targetProject;

  
  public function setAdditionalLicenses($additionalLicenses)
  {
    $this->additionalLicenses = $additionalLicenses;
  }
  
  public function getAdditionalLicenses()
  {
    return $this->additionalLicenses;
  }
  
  public function setDataDiskImageImport(DataDiskImageImport $dataDiskImageImport)
  {
    $this->dataDiskImageImport = $dataDiskImageImport;
  }
  
  public function getDataDiskImageImport()
  {
    return $this->dataDiskImageImport;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setImageName($imageName)
  {
    $this->imageName = $imageName;
  }
  
  public function getImageName()
  {
    return $this->imageName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setOsAdaptationParameters(ImageImportOsAdaptationParameters $osAdaptationParameters)
  {
    $this->osAdaptationParameters = $osAdaptationParameters;
  }
  
  public function getOsAdaptationParameters()
  {
    return $this->osAdaptationParameters;
  }
  
  public function setSingleRegionStorage($singleRegionStorage)
  {
    $this->singleRegionStorage = $singleRegionStorage;
  }
  
  public function getSingleRegionStorage()
  {
    return $this->singleRegionStorage;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
}


class_alias(DiskImageTargetDetails::class, 'Google_Service_VMMigrationService_DiskImageTargetDetails');
