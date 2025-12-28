<?php


namespace Google\Service\Connectors;

class Readers extends \Google\Collection
{
  protected $collection_key = 'principals';
  protected $principalsType = Principal::class;
  protected $principalsDataType = 'array';

  
  public function setPrincipals($principals)
  {
    $this->principals = $principals;
  }
  
  public function getPrincipals()
  {
    return $this->principals;
  }
}


class_alias(Readers::class, 'Google_Service_Connectors_Readers');
