<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ProcessorVersionAlias extends \Google\Model
{
  
  public $alias;
  
  public $processorVersion;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setProcessorVersion($processorVersion)
  {
    $this->processorVersion = $processorVersion;
  }
  
  public function getProcessorVersion()
  {
    return $this->processorVersion;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ProcessorVersionAlias::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ProcessorVersionAlias');
