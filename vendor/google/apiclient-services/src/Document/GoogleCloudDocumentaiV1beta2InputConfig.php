<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2InputConfig extends \Google\Model
{
  
  public $contents;
  protected $gcsSourceType = GoogleCloudDocumentaiV1beta2GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $mimeType;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setGcsSource(GoogleCloudDocumentaiV1beta2GcsSource $gcsSource)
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


class_alias(GoogleCloudDocumentaiV1beta2InputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2InputConfig');
