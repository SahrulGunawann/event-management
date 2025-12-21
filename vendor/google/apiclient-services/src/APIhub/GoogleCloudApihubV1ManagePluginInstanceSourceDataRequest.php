<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ManagePluginInstanceSourceDataRequest extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_UPLOAD = 'UPLOAD';
  
  public const ACTION_DELETE = 'DELETE';
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_PROXY_DEPLOYMENT_MANIFEST = 'PROXY_DEPLOYMENT_MANIFEST';
  
  public const DATA_TYPE_ENVIRONMENT_MANIFEST = 'ENVIRONMENT_MANIFEST';
  
  public const DATA_TYPE_PROXY_BUNDLE = 'PROXY_BUNDLE';
  
  public const DATA_TYPE_SHARED_FLOW_BUNDLE = 'SHARED_FLOW_BUNDLE';
  
  public $action;
  
  public $data;
  
  public $dataType;
  
  public $relativePath;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setRelativePath($relativePath)
  {
    $this->relativePath = $relativePath;
  }
  
  public function getRelativePath()
  {
    return $this->relativePath;
  }
}


class_alias(GoogleCloudApihubV1ManagePluginInstanceSourceDataRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1ManagePluginInstanceSourceDataRequest');
