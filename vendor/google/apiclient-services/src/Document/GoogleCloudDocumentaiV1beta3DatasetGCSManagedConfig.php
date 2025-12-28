<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DatasetGCSManagedConfig extends \Google\Model
{
  protected $gcsPrefixType = GoogleCloudDocumentaiV1beta3GcsPrefix::class;
  protected $gcsPrefixDataType = '';

  
  public function setGcsPrefix(GoogleCloudDocumentaiV1beta3GcsPrefix $gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DatasetGCSManagedConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DatasetGCSManagedConfig');
