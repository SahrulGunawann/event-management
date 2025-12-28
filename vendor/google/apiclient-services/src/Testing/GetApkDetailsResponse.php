<?php


namespace Google\Service\Testing;

class GetApkDetailsResponse extends \Google\Model
{
  protected $apkDetailType = ApkDetail::class;
  protected $apkDetailDataType = '';

  
  public function setApkDetail(ApkDetail $apkDetail)
  {
    $this->apkDetail = $apkDetail;
  }
  
  public function getApkDetail()
  {
    return $this->apkDetail;
  }
}


class_alias(GetApkDetailsResponse::class, 'Google_Service_Testing_GetApkDetailsResponse');
