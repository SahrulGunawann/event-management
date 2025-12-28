<?php


namespace Google\Service\CloudBuild;

class Secrets extends \Google\Collection
{
  protected $collection_key = 'secretManager';
  protected $inlineType = InlineSecret::class;
  protected $inlineDataType = 'array';
  protected $secretManagerType = SecretManagerSecret::class;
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


class_alias(Secrets::class, 'Google_Service_CloudBuild_Secrets');
