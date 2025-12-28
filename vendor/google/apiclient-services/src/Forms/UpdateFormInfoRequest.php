<?php


namespace Google\Service\Forms;

class UpdateFormInfoRequest extends \Google\Model
{
  protected $infoType = Info::class;
  protected $infoDataType = '';
  
  public $updateMask;

  
  public function setInfo(Info $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateFormInfoRequest::class, 'Google_Service_Forms_UpdateFormInfoRequest');
