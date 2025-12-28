<?php


namespace Google\Service\DriveActivity;

class ActionDetail extends \Google\Model
{
  protected $appliedLabelChangeType = AppliedLabelChange::class;
  protected $appliedLabelChangeDataType = '';
  protected $commentType = Comment::class;
  protected $commentDataType = '';
  protected $createType = Create::class;
  protected $createDataType = '';
  protected $deleteType = Delete::class;
  protected $deleteDataType = '';
  protected $dlpChangeType = DataLeakPreventionChange::class;
  protected $dlpChangeDataType = '';
  protected $editType = Edit::class;
  protected $editDataType = '';
  protected $moveType = Move::class;
  protected $moveDataType = '';
  protected $permissionChangeType = PermissionChange::class;
  protected $permissionChangeDataType = '';
  protected $referenceType = ApplicationReference::class;
  protected $referenceDataType = '';
  protected $renameType = Rename::class;
  protected $renameDataType = '';
  protected $restoreType = Restore::class;
  protected $restoreDataType = '';
  protected $settingsChangeType = SettingsChange::class;
  protected $settingsChangeDataType = '';

  
  public function setAppliedLabelChange(AppliedLabelChange $appliedLabelChange)
  {
    $this->appliedLabelChange = $appliedLabelChange;
  }
  
  public function getAppliedLabelChange()
  {
    return $this->appliedLabelChange;
  }
  
  public function setComment(Comment $comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setCreate(Create $create)
  {
    $this->create = $create;
  }
  
  public function getCreate()
  {
    return $this->create;
  }
  
  public function setDelete(Delete $delete)
  {
    $this->delete = $delete;
  }
  
  public function getDelete()
  {
    return $this->delete;
  }
  
  public function setDlpChange(DataLeakPreventionChange $dlpChange)
  {
    $this->dlpChange = $dlpChange;
  }
  
  public function getDlpChange()
  {
    return $this->dlpChange;
  }
  
  public function setEdit(Edit $edit)
  {
    $this->edit = $edit;
  }
  
  public function getEdit()
  {
    return $this->edit;
  }
  
  public function setMove(Move $move)
  {
    $this->move = $move;
  }
  
  public function getMove()
  {
    return $this->move;
  }
  
  public function setPermissionChange(PermissionChange $permissionChange)
  {
    $this->permissionChange = $permissionChange;
  }
  
  public function getPermissionChange()
  {
    return $this->permissionChange;
  }
  
  public function setReference(ApplicationReference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
  
  public function setRename(Rename $rename)
  {
    $this->rename = $rename;
  }
  
  public function getRename()
  {
    return $this->rename;
  }
  
  public function setRestore(Restore $restore)
  {
    $this->restore = $restore;
  }
  
  public function getRestore()
  {
    return $this->restore;
  }
  
  public function setSettingsChange(SettingsChange $settingsChange)
  {
    $this->settingsChange = $settingsChange;
  }
  
  public function getSettingsChange()
  {
    return $this->settingsChange;
  }
}


class_alias(ActionDetail::class, 'Google_Service_DriveActivity_ActionDetail');
