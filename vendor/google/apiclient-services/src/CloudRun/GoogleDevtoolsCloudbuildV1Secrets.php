<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1Secrets extends \Google\Collection
{
  protected $collection_key = 'secretManager';
  protected $inlineType = GoogleDevtoolsCloudbuildV1InlineSecret::class;
  protected $inlineDataType = 'array';
  protected $secretManagerType = GoogleDevtoolsCloudbuildV1SecretManagerSecret::class;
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


class_alias(GoogleDevtoolsCloudbuildV1Secrets::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1Secrets');
