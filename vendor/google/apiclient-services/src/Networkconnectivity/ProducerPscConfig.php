<?php


namespace Google\Service\Networkconnectivity;

class ProducerPscConfig extends \Google\Model
{
  protected $automatedDnsCreationSpecType = AutomatedDnsCreationSpec::class;
  protected $automatedDnsCreationSpecDataType = '';
  
  public $serviceAttachmentUri;

  
  public function setAutomatedDnsCreationSpec(AutomatedDnsCreationSpec $automatedDnsCreationSpec)
  {
    $this->automatedDnsCreationSpec = $automatedDnsCreationSpec;
  }
  
  public function getAutomatedDnsCreationSpec()
  {
    return $this->automatedDnsCreationSpec;
  }
  
  public function setServiceAttachmentUri($serviceAttachmentUri)
  {
    $this->serviceAttachmentUri = $serviceAttachmentUri;
  }
  
  public function getServiceAttachmentUri()
  {
    return $this->serviceAttachmentUri;
  }
}


class_alias(ProducerPscConfig::class, 'Google_Service_Networkconnectivity_ProducerPscConfig');
