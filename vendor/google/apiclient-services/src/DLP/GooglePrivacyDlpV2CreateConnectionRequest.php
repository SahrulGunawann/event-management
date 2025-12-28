<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateConnectionRequest extends \Google\Model
{
  protected $connectionType = GooglePrivacyDlpV2Connection::class;
  protected $connectionDataType = '';

  
  public function setConnection(GooglePrivacyDlpV2Connection $connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
}


class_alias(GooglePrivacyDlpV2CreateConnectionRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateConnectionRequest');
