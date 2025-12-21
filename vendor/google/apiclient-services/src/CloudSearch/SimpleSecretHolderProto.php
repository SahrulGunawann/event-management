<?php


namespace Google\Service\CloudSearch;

class SimpleSecretHolderProto extends \Google\Model
{
  protected $labelType = SimpleSecretLabelProto::class;
  protected $labelDataType = '';

  
  public function setLabel(SimpleSecretLabelProto $label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(SimpleSecretHolderProto::class, 'Google_Service_CloudSearch_SimpleSecretHolderProto');
