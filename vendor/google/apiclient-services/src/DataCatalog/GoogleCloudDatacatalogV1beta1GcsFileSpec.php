<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1GcsFileSpec extends \Google\Model
{
  public $filePath;
  protected $gcsTimestampsType = GoogleCloudDatacatalogV1beta1SystemTimestamps::class;
  protected $gcsTimestampsDataType = '';
  public $sizeBytes;

  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setGcsTimestamps(GoogleCloudDatacatalogV1beta1SystemTimestamps $gcsTimestamps)
  {
    $this->gcsTimestamps = $gcsTimestamps;
  }
  
  public function getGcsTimestamps()
  {
    return $this->gcsTimestamps;
  }
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1GcsFileSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1GcsFileSpec');
