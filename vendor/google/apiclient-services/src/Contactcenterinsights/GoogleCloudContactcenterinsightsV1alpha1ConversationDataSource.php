<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationDataSource extends \Google\Model
{
  protected $dialogflowSourceType = GoogleCloudContactcenterinsightsV1alpha1DialogflowSource::class;
  protected $dialogflowSourceDataType = '';
  protected $gcsSourceType = GoogleCloudContactcenterinsightsV1alpha1GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $metadataUri;

  
  public function setDialogflowSource(GoogleCloudContactcenterinsightsV1alpha1DialogflowSource $dialogflowSource)
  {
    $this->dialogflowSource = $dialogflowSource;
  }
  
  public function getDialogflowSource()
  {
    return $this->dialogflowSource;
  }
  
  public function setGcsSource(GoogleCloudContactcenterinsightsV1alpha1GcsSource $gcsSource)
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationDataSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationDataSource');
