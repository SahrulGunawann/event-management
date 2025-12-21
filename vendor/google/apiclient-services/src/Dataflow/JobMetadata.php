<?php


namespace Google\Service\Dataflow;

class JobMetadata extends \Google\Collection
{
  protected $collection_key = 'spannerDetails';
  protected $bigTableDetailsType = BigTableIODetails::class;
  protected $bigTableDetailsDataType = 'array';
  protected $bigqueryDetailsType = BigQueryIODetails::class;
  protected $bigqueryDetailsDataType = 'array';
  protected $datastoreDetailsType = DatastoreIODetails::class;
  protected $datastoreDetailsDataType = 'array';
  protected $fileDetailsType = FileIODetails::class;
  protected $fileDetailsDataType = 'array';
  protected $pubsubDetailsType = PubSubIODetails::class;
  protected $pubsubDetailsDataType = 'array';
  protected $sdkVersionType = SdkVersion::class;
  protected $sdkVersionDataType = '';
  protected $spannerDetailsType = SpannerIODetails::class;
  protected $spannerDetailsDataType = 'array';
  
  public $userDisplayProperties;

  
  public function setBigTableDetails($bigTableDetails)
  {
    $this->bigTableDetails = $bigTableDetails;
  }
  
  public function getBigTableDetails()
  {
    return $this->bigTableDetails;
  }
  
  public function setBigqueryDetails($bigqueryDetails)
  {
    $this->bigqueryDetails = $bigqueryDetails;
  }
  
  public function getBigqueryDetails()
  {
    return $this->bigqueryDetails;
  }
  
  public function setDatastoreDetails($datastoreDetails)
  {
    $this->datastoreDetails = $datastoreDetails;
  }
  
  public function getDatastoreDetails()
  {
    return $this->datastoreDetails;
  }
  
  public function setFileDetails($fileDetails)
  {
    $this->fileDetails = $fileDetails;
  }
  
  public function getFileDetails()
  {
    return $this->fileDetails;
  }
  
  public function setPubsubDetails($pubsubDetails)
  {
    $this->pubsubDetails = $pubsubDetails;
  }
  
  public function getPubsubDetails()
  {
    return $this->pubsubDetails;
  }
  
  public function setSdkVersion(SdkVersion $sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
  
  public function setSpannerDetails($spannerDetails)
  {
    $this->spannerDetails = $spannerDetails;
  }
  
  public function getSpannerDetails()
  {
    return $this->spannerDetails;
  }
  
  public function setUserDisplayProperties($userDisplayProperties)
  {
    $this->userDisplayProperties = $userDisplayProperties;
  }
  
  public function getUserDisplayProperties()
  {
    return $this->userDisplayProperties;
  }
}


class_alias(JobMetadata::class, 'Google_Service_Dataflow_JobMetadata');
