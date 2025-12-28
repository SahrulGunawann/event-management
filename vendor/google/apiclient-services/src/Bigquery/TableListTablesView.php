<?php


namespace Google\Service\Bigquery;

class TableListTablesView extends \Google\Model
{
  protected $privacyPolicyType = PrivacyPolicy::class;
  protected $privacyPolicyDataType = '';
  
  public $useLegacySql;

  
  public function setPrivacyPolicy(PrivacyPolicy $privacyPolicy)
  {
    $this->privacyPolicy = $privacyPolicy;
  }
  
  public function getPrivacyPolicy()
  {
    return $this->privacyPolicy;
  }
  
  public function setUseLegacySql($useLegacySql)
  {
    $this->useLegacySql = $useLegacySql;
  }
  
  public function getUseLegacySql()
  {
    return $this->useLegacySql;
  }
}


class_alias(TableListTablesView::class, 'Google_Service_Bigquery_TableListTablesView');
