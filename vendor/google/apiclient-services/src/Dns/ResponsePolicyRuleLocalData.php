<?php


namespace Google\Service\Dns;

class ResponsePolicyRuleLocalData extends \Google\Collection
{
  protected $collection_key = 'localDatas';
  protected $localDatasType = ResourceRecordSet::class;
  protected $localDatasDataType = 'array';

  
  public function setLocalDatas($localDatas)
  {
    $this->localDatas = $localDatas;
  }
  
  public function getLocalDatas()
  {
    return $this->localDatas;
  }
}


class_alias(ResponsePolicyRuleLocalData::class, 'Google_Service_Dns_ResponsePolicyRuleLocalData');
