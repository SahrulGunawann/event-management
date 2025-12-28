<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ProcessorVersionDeprecationInfo extends \Google\Model
{
  
  public $deprecationTime;
  
  public $replacementProcessorVersion;

  
  public function setDeprecationTime($deprecationTime)
  {
    $this->deprecationTime = $deprecationTime;
  }
  
  public function getDeprecationTime()
  {
    return $this->deprecationTime;
  }
  
  public function setReplacementProcessorVersion($replacementProcessorVersion)
  {
    $this->replacementProcessorVersion = $replacementProcessorVersion;
  }
  
  public function getReplacementProcessorVersion()
  {
    return $this->replacementProcessorVersion;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ProcessorVersionDeprecationInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ProcessorVersionDeprecationInfo');
