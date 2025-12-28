<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p1beta1InputConfig extends \Google\Model
{
  
  public $content;
  protected $gcsSourceType = GoogleCloudVisionV1p1beta1GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGcsSource(GoogleCloudVisionV1p1beta1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudVisionV1p1beta1InputConfig::class, 'Google_Service_Vision_GoogleCloudVisionV1p1beta1InputConfig');
