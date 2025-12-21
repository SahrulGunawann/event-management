<?php


namespace Google\Service\CloudHealthcare;

class FhirStore extends \Google\Collection
{
  
  public const COMPLEX_DATA_TYPE_REFERENCE_PARSING_COMPLEX_DATA_TYPE_REFERENCE_PARSING_UNSPECIFIED = 'COMPLEX_DATA_TYPE_REFERENCE_PARSING_UNSPECIFIED';
  
  public const COMPLEX_DATA_TYPE_REFERENCE_PARSING_DISABLED = 'DISABLED';
  
  public const COMPLEX_DATA_TYPE_REFERENCE_PARSING_ENABLED = 'ENABLED';
  
  public const VERSION_VERSION_UNSPECIFIED = 'VERSION_UNSPECIFIED';
  
  public const VERSION_DSTU2 = 'DSTU2';
  
  public const VERSION_STU3 = 'STU3';
  
  public const VERSION_R4 = 'R4';
  
  public const VERSION_R5 = 'R5';
  protected $collection_key = 'streamConfigs';
  protected $bulkExportGcsDestinationType = BulkExportGcsDestination::class;
  protected $bulkExportGcsDestinationDataType = '';
  
  public $complexDataTypeReferenceParsing;
  protected $consentConfigType = ConsentConfig::class;
  protected $consentConfigDataType = '';
  
  public $defaultSearchHandlingStrict;
  
  public $disableReferentialIntegrity;
  
  public $disableResourceVersioning;
  
  public $enableUpdateCreate;
  
  public $labels;
  
  public $name;
  protected $notificationConfigType = NotificationConfig::class;
  protected $notificationConfigDataType = '';
  protected $notificationConfigsType = FhirNotificationConfig::class;
  protected $notificationConfigsDataType = 'array';
  protected $streamConfigsType = StreamConfig::class;
  protected $streamConfigsDataType = 'array';
  protected $validationConfigType = ValidationConfig::class;
  protected $validationConfigDataType = '';
  
  public $version;

  
  public function setBulkExportGcsDestination(BulkExportGcsDestination $bulkExportGcsDestination)
  {
    $this->bulkExportGcsDestination = $bulkExportGcsDestination;
  }
  
  public function getBulkExportGcsDestination()
  {
    return $this->bulkExportGcsDestination;
  }
  
  public function setComplexDataTypeReferenceParsing($complexDataTypeReferenceParsing)
  {
    $this->complexDataTypeReferenceParsing = $complexDataTypeReferenceParsing;
  }
  
  public function getComplexDataTypeReferenceParsing()
  {
    return $this->complexDataTypeReferenceParsing;
  }
  
  public function setConsentConfig(ConsentConfig $consentConfig)
  {
    $this->consentConfig = $consentConfig;
  }
  
  public function getConsentConfig()
  {
    return $this->consentConfig;
  }
  
  public function setDefaultSearchHandlingStrict($defaultSearchHandlingStrict)
  {
    $this->defaultSearchHandlingStrict = $defaultSearchHandlingStrict;
  }
  
  public function getDefaultSearchHandlingStrict()
  {
    return $this->defaultSearchHandlingStrict;
  }
  
  public function setDisableReferentialIntegrity($disableReferentialIntegrity)
  {
    $this->disableReferentialIntegrity = $disableReferentialIntegrity;
  }
  
  public function getDisableReferentialIntegrity()
  {
    return $this->disableReferentialIntegrity;
  }
  
  public function setDisableResourceVersioning($disableResourceVersioning)
  {
    $this->disableResourceVersioning = $disableResourceVersioning;
  }
  
  public function getDisableResourceVersioning()
  {
    return $this->disableResourceVersioning;
  }
  
  public function setEnableUpdateCreate($enableUpdateCreate)
  {
    $this->enableUpdateCreate = $enableUpdateCreate;
  }
  
  public function getEnableUpdateCreate()
  {
    return $this->enableUpdateCreate;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationConfig(NotificationConfig $notificationConfig)
  {
    $this->notificationConfig = $notificationConfig;
  }
  
  public function getNotificationConfig()
  {
    return $this->notificationConfig;
  }
  
  public function setNotificationConfigs($notificationConfigs)
  {
    $this->notificationConfigs = $notificationConfigs;
  }
  
  public function getNotificationConfigs()
  {
    return $this->notificationConfigs;
  }
  
  public function setStreamConfigs($streamConfigs)
  {
    $this->streamConfigs = $streamConfigs;
  }
  
  public function getStreamConfigs()
  {
    return $this->streamConfigs;
  }
  
  public function setValidationConfig(ValidationConfig $validationConfig)
  {
    $this->validationConfig = $validationConfig;
  }
  
  public function getValidationConfig()
  {
    return $this->validationConfig;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(FhirStore::class, 'Google_Service_CloudHealthcare_FhirStore');
