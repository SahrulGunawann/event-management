<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1Action extends \Google\Model
{
  protected $accessControlType = GoogleCloudContentwarehouseV1AccessControlAction::class;
  protected $accessControlDataType = '';
  
  public $actionId;
  protected $addToFolderType = GoogleCloudContentwarehouseV1AddToFolderAction::class;
  protected $addToFolderDataType = '';
  protected $dataUpdateType = GoogleCloudContentwarehouseV1DataUpdateAction::class;
  protected $dataUpdateDataType = '';
  protected $dataValidationType = GoogleCloudContentwarehouseV1DataValidationAction::class;
  protected $dataValidationDataType = '';
  protected $deleteDocumentActionType = GoogleCloudContentwarehouseV1DeleteDocumentAction::class;
  protected $deleteDocumentActionDataType = '';
  protected $publishToPubSubType = GoogleCloudContentwarehouseV1PublishAction::class;
  protected $publishToPubSubDataType = '';
  protected $removeFromFolderActionType = GoogleCloudContentwarehouseV1RemoveFromFolderAction::class;
  protected $removeFromFolderActionDataType = '';

  
  public function setAccessControl(GoogleCloudContentwarehouseV1AccessControlAction $accessControl)
  {
    $this->accessControl = $accessControl;
  }
  
  public function getAccessControl()
  {
    return $this->accessControl;
  }
  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setAddToFolder(GoogleCloudContentwarehouseV1AddToFolderAction $addToFolder)
  {
    $this->addToFolder = $addToFolder;
  }
  
  public function getAddToFolder()
  {
    return $this->addToFolder;
  }
  
  public function setDataUpdate(GoogleCloudContentwarehouseV1DataUpdateAction $dataUpdate)
  {
    $this->dataUpdate = $dataUpdate;
  }
  
  public function getDataUpdate()
  {
    return $this->dataUpdate;
  }
  
  public function setDataValidation(GoogleCloudContentwarehouseV1DataValidationAction $dataValidation)
  {
    $this->dataValidation = $dataValidation;
  }
  
  public function getDataValidation()
  {
    return $this->dataValidation;
  }
  
  public function setDeleteDocumentAction(GoogleCloudContentwarehouseV1DeleteDocumentAction $deleteDocumentAction)
  {
    $this->deleteDocumentAction = $deleteDocumentAction;
  }
  
  public function getDeleteDocumentAction()
  {
    return $this->deleteDocumentAction;
  }
  
  public function setPublishToPubSub(GoogleCloudContentwarehouseV1PublishAction $publishToPubSub)
  {
    $this->publishToPubSub = $publishToPubSub;
  }
  
  public function getPublishToPubSub()
  {
    return $this->publishToPubSub;
  }
  
  public function setRemoveFromFolderAction(GoogleCloudContentwarehouseV1RemoveFromFolderAction $removeFromFolderAction)
  {
    $this->removeFromFolderAction = $removeFromFolderAction;
  }
  
  public function getRemoveFromFolderAction()
  {
    return $this->removeFromFolderAction;
  }
}


class_alias(GoogleCloudContentwarehouseV1Action::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1Action');
