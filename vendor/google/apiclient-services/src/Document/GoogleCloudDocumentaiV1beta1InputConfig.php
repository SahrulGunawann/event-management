<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1InputConfig extends \Google\Model
{
  protected $gcsSourceType = GoogleCloudDocumentaiV1beta1GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $mimeType;

  
  public function setGcsSource(GoogleCloudDocumentaiV1beta1GcsSource $gcsSource)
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


class_alias(GoogleCloudDocumentaiV1beta1InputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1InputConfig');
