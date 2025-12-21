<?php


namespace Google\Service\ContainerAnalysis;

class Build extends \Google\Model
{
  public $builderVersion;
  protected $signatureType = BuildSignature::class;
  protected $signatureDataType = '';

  public function setBuilderVersion($builderVersion)
  {
    $this->builderVersion = $builderVersion;
  }
  public function getBuilderVersion()
  {
    return $this->builderVersion;
  }
  
  public function setSignature(BuildSignature $signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(Build::class, 'Google_Service_ContainerAnalysis_Build');
