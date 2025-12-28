<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationDataSource extends \Google\Model
{
  protected $dialogflowSourceType = GoogleCloudContactcenterinsightsV1mainDialogflowSource::class;
  protected $dialogflowSourceDataType = '';
  protected $gcsSourceType = GoogleCloudContactcenterinsightsV1mainGcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $metadataUri;

  
  public function setDialogflowSource(GoogleCloudContactcenterinsightsV1mainDialogflowSource $dialogflowSource)
  {
    $this->dialogflowSource = $dialogflowSource;
  }
  
  public function getDialogflowSource()
  {
    return $this->dialogflowSource;
  }
  
  public function setGcsSource(GoogleCloudContactcenterinsightsV1mainGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setMetadataUri($metadataUri)
  {
    $this->metadataUri = $metadataUri;
  }
  
  public function getMetadataUri()
  {
    return $this->metadataUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainConversationDataSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationDataSource');
