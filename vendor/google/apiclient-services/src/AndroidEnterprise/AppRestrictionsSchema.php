<?php


namespace Google\Service\AndroidEnterprise;

class AppRestrictionsSchema extends \Google\Collection
{
  protected $collection_key = 'restrictions';
  
  public $kind;
  protected $restrictionsType = AppRestrictionsSchemaRestriction::class;
  protected $restrictionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRestrictions($restrictions)
  {
    $this->restrictions = $restrictions;
  }
  
  public function getRestrictions()
  {
    return $this->restrictions;
  }
}


class_alias(AppRestrictionsSchema::class, 'Google_Service_AndroidEnterprise_AppRestrictionsSchema');
