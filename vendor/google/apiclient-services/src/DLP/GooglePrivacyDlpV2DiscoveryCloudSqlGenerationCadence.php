<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryCloudSqlGenerationCadence extends \Google\Model
{
  
  public const REFRESH_FREQUENCY_UPDATE_FREQUENCY_UNSPECIFIED = 'UPDATE_FREQUENCY_UNSPECIFIED';
  
  public const REFRESH_FREQUENCY_UPDATE_FREQUENCY_NEVER = 'UPDATE_FREQUENCY_NEVER';
  
  public const REFRESH_FREQUENCY_UPDATE_FREQUENCY_DAILY = 'UPDATE_FREQUENCY_DAILY';
  
  public const REFRESH_FREQUENCY_UPDATE_FREQUENCY_MONTHLY = 'UPDATE_FREQUENCY_MONTHLY';
  protected $inspectTemplateModifiedCadenceType = GooglePrivacyDlpV2DiscoveryInspectTemplateModifiedCadence::class;
  protected $inspectTemplateModifiedCadenceDataType = '';
  
  public $refreshFrequency;
  protected $schemaModifiedCadenceType = GooglePrivacyDlpV2SchemaModifiedCadence::class;
  protected $schemaModifiedCadenceDataType = '';

  
  public function setInspectTemplateModifiedCadence(GooglePrivacyDlpV2DiscoveryInspectTemplateModifiedCadence $inspectTemplateModifiedCadence)
  {
    $this->inspectTemplateModifiedCadence = $inspectTemplateModifiedCadence;
  }
  
  public function getInspectTemplateModifiedCadence()
  {
    return $this->inspectTemplateModifiedCadence;
  }
  
  public function setRefreshFrequency($refreshFrequency)
  {
    $this->refreshFrequency = $refreshFrequency;
  }
  
  public function getRefreshFrequency()
  {
    return $this->refreshFrequency;
  }
  
  public function setSchemaModifiedCadence(GooglePrivacyDlpV2SchemaModifiedCadence $schemaModifiedCadence)
  {
    $this->schemaModifiedCadence = $schemaModifiedCadence;
  }
  
  public function getSchemaModifiedCadence()
  {
    return $this->schemaModifiedCadence;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryCloudSqlGenerationCadence::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryCloudSqlGenerationCadence');
