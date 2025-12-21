<?php


namespace Google\Service\BigQueryConnectionService;

class Connection extends \Google\Model
{
  protected $awsType = AwsProperties::class;
  protected $awsDataType = '';
  protected $azureType = AzureProperties::class;
  protected $azureDataType = '';
  protected $cloudResourceType = CloudResourceProperties::class;
  protected $cloudResourceDataType = '';
  protected $cloudSpannerType = CloudSpannerProperties::class;
  protected $cloudSpannerDataType = '';
  protected $cloudSqlType = CloudSqlProperties::class;
  protected $cloudSqlDataType = '';
  protected $configurationType = ConnectorConfiguration::class;
  protected $configurationDataType = '';
  
  public $creationTime;
  
  public $description;
  
  public $friendlyName;
  
  public $hasCredential;
  
  public $kmsKeyName;
  
  public $lastModifiedTime;
  
  public $name;
  protected $salesforceDataCloudType = SalesforceDataCloudProperties::class;
  protected $salesforceDataCloudDataType = '';
  protected $sparkType = SparkProperties::class;
  protected $sparkDataType = '';

  
  public function setAws(AwsProperties $aws)
  {
    $this->aws = $aws;
  }
  
  public function getAws()
  {
    return $this->aws;
  }
  
  public function setAzure(AzureProperties $azure)
  {
    $this->azure = $azure;
  }
  
  public function getAzure()
  {
    return $this->azure;
  }
  
  public function setCloudResource(CloudResourceProperties $cloudResource)
  {
    $this->cloudResource = $cloudResource;
  }
  
  public function getCloudResource()
  {
    return $this->cloudResource;
  }
  
  public function setCloudSpanner(CloudSpannerProperties $cloudSpanner)
  {
    $this->cloudSpanner = $cloudSpanner;
  }
  
  public function getCloudSpanner()
  {
    return $this->cloudSpanner;
  }
  
  public function setCloudSql(CloudSqlProperties $cloudSql)
  {
    $this->cloudSql = $cloudSql;
  }
  
  public function getCloudSql()
  {
    return $this->cloudSql;
  }
  
  public function setConfiguration(ConnectorConfiguration $configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setHasCredential($hasCredential)
  {
    $this->hasCredential = $hasCredential;
  }
  
  public function getHasCredential()
  {
    return $this->hasCredential;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSalesforceDataCloud(SalesforceDataCloudProperties $salesforceDataCloud)
  {
    $this->salesforceDataCloud = $salesforceDataCloud;
  }
  
  public function getSalesforceDataCloud()
  {
    return $this->salesforceDataCloud;
  }
  
  public function setSpark(SparkProperties $spark)
  {
    $this->spark = $spark;
  }
  
  public function getSpark()
  {
    return $this->spark;
  }
}


class_alias(Connection::class, 'Google_Service_BigQueryConnectionService_Connection');
