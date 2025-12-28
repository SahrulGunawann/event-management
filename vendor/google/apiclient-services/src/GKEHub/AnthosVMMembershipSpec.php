<?php


namespace Google\Service\GKEHub;

class AnthosVMMembershipSpec extends \Google\Collection
{
  protected $collection_key = 'subfeaturesSpec';
  protected $subfeaturesSpecType = AnthosVMSubFeatureSpec::class;
  protected $subfeaturesSpecDataType = 'array';

  
  public function setSubfeaturesSpec($subfeaturesSpec)
  {
    $this->subfeaturesSpec = $subfeaturesSpec;
  }
  
  public function getSubfeaturesSpec()
  {
    return $this->subfeaturesSpec;
  }
}


class_alias(AnthosVMMembershipSpec::class, 'Google_Service_GKEHub_AnthosVMMembershipSpec');
