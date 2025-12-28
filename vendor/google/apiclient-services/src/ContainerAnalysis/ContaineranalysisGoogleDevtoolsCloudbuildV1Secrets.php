<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1Secrets extends \Google\Collection
{
  protected $collection_key = 'secretManager';
  protected $inlineType = ContaineranalysisGoogleDevtoolsCloudbuildV1InlineSecret::class;
  protected $inlineDataType = 'array';
  protected $secretManagerType = ContaineranalysisGoogleDevtoolsCloudbuildV1SecretManagerSecret::class;
  protected $secretManagerDataType = 'array';

  
  public function setInline($inline)
  {
    $this->inline = $inline;
  }
  
  public function getInline()
  {
    return $this->inline;
  }
  
  public function setSecretManager($secretManager)
  {
    $this->secretManager = $secretManager;
  }
  
  public function getSecretManager()
  {
    return $this->secretManager;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1Secrets::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1Secrets');
