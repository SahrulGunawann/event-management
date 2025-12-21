<?php


namespace Google\Service\AndroidEnterprise;

class EnterprisesListResponse extends \Google\Collection
{
  protected $collection_key = 'enterprise';
  protected $enterpriseType = Enterprise::class;
  protected $enterpriseDataType = 'array';

  
  public function setEnterprise($enterprise)
  {
    $this->enterprise = $enterprise;
  }
  
  public function getEnterprise()
  {
    return $this->enterprise;
  }
}


class_alias(EnterprisesListResponse::class, 'Google_Service_AndroidEnterprise_EnterprisesListResponse');
