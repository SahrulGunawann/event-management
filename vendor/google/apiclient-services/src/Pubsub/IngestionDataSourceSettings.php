<?php


namespace Google\Service\Pubsub;

class IngestionDataSourceSettings extends \Google\Model
{
  protected $awsKinesisType = AwsKinesis::class;
  protected $awsKinesisDataType = '';
  protected $awsMskType = AwsMsk::class;
  protected $awsMskDataType = '';
  protected $azureEventHubsType = AzureEventHubs::class;
  protected $azureEventHubsDataType = '';
  protected $cloudStorageType = CloudStorage::class;
  protected $cloudStorageDataType = '';
  protected $confluentCloudType = ConfluentCloud::class;
  protected $confluentCloudDataType = '';
  protected $platformLogsSettingsType = PlatformLogsSettings::class;
  protected $platformLogsSettingsDataType = '';

  
  public function setAwsKinesis(AwsKinesis $awsKinesis)
  {
    $this->awsKinesis = $awsKinesis;
  }
  
  public function getAwsKinesis()
  {
    return $this->awsKinesis;
  }
  
  public function setAwsMsk(AwsMsk $awsMsk)
  {
    $this->awsMsk = $awsMsk;
  }
  
  public function getAwsMsk()
  {
    return $this->awsMsk;
  }
  
  public function setAzureEventHubs(AzureEventHubs $azureEventHubs)
  {
    $this->azureEventHubs = $azureEventHubs;
  }
  
  public function getAzureEventHubs()
  {
    return $this->azureEventHubs;
  }
  
  public function setCloudStorage(CloudStorage $cloudStorage)
  {
    $this->cloudStorage = $cloudStorage;
  }
  
  public function getCloudStorage()
  {
    return $this->cloudStorage;
  }
  
  public function setConfluentCloud(ConfluentCloud $confluentCloud)
  {
    $this->confluentCloud = $confluentCloud;
  }
  
  public function getConfluentCloud()
  {
    return $this->confluentCloud;
  }
  
  public function setPlatformLogsSettings(PlatformLogsSettings $platformLogsSettings)
  {
    $this->platformLogsSettings = $platformLogsSettings;
  }
  
  public function getPlatformLogsSettings()
  {
    return $this->platformLogsSettings;
  }
}


class_alias(IngestionDataSourceSettings::class, 'Google_Service_Pubsub_IngestionDataSourceSettings');
