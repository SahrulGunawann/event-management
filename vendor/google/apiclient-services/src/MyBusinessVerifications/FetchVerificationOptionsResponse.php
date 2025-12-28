<?php


namespace Google\Service\MyBusinessVerifications;

class FetchVerificationOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'options';
  protected $optionsType = VerificationOption::class;
  protected $optionsDataType = 'array';

  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(FetchVerificationOptionsResponse::class, 'Google_Service_MyBusinessVerifications_FetchVerificationOptionsResponse');
