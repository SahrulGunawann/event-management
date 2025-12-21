<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UpdateConnectionRequest extends \Google\Model
{
  protected $connectionType = GooglePrivacyDlpV2Connection::class;
  protected $connectionDataType = '';
  
  public $updateMask;

  
  public function setConnection(GooglePrivacyDlpV2Connection $connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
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


class_alias(GooglePrivacyDlpV2UpdateConnectionRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2UpdateConnectionRequest');
