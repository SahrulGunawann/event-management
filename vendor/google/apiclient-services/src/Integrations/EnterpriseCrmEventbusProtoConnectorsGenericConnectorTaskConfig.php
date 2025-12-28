<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoConnectorsGenericConnectorTaskConfig extends \Google\Model
{
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  public const OPERATION_EXECUTE_ACTION = 'EXECUTE_ACTION';
  public const OPERATION_LIST_ENTITIES = 'LIST_ENTITIES';
  public const OPERATION_GET_ENTITY = 'GET_ENTITY';
  public const OPERATION_CREATE_ENTITY = 'CREATE_ENTITY';
  public const OPERATION_UPDATE_ENTITY = 'UPDATE_ENTITY';
  public const OPERATION_DELETE_ENTITY = 'DELETE_ENTITY';
  public const OPERATION_EXECUTE_QUERY = 'EXECUTE_QUERY';
  protected $connectionType = EnterpriseCrmEventbusProtoConnectorsConnection::class;
  protected $connectionDataType = '';
  
  public $operation;

  
  public function setConnection(EnterpriseCrmEventbusProtoConnectorsConnection $connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
}


class_alias(EnterpriseCrmEventbusProtoConnectorsGenericConnectorTaskConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoConnectorsGenericConnectorTaskConfig');
