<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2UserEventInputConfig extends \Google\Model
{
  protected $bigQuerySourceType = GoogleCloudRetailV2BigQuerySource::class;
  protected $bigQuerySourceDataType = '';
  protected $gcsSourceType = GoogleCloudRetailV2GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $userEventInlineSourceType = GoogleCloudRetailV2UserEventInlineSource::class;
  protected $userEventInlineSourceDataType = '';

  
  public function setBigQuerySource(GoogleCloudRetailV2BigQuerySource $bigQuerySource)
  {
    $this->bigQuerySource = $bigQuerySource;
  }
  
  public function getBigQuerySource()
  {
    return $this->bigQuerySource;
  }
  
  public function setGcsSource(GoogleCloudRetailV2GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setUserEventInlineSource(GoogleCloudRetailV2UserEventInlineSource $userEventInlineSource)
  {
    $this->userEventInlineSource = $userEventInlineSource;
  }
  
  public function getUserEventInlineSource()
  {
    return $this->userEventInlineSource;
  }
}


class_alias(GoogleCloudRetailV2UserEventInputConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2UserEventInputConfig');
