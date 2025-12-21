<?php


namespace Google\Service\DriveActivity;

class FieldValue extends \Google\Model
{
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $integerType = DriveactivityInteger::class;
  protected $integerDataType = '';
  protected $selectionType = Selection::class;
  protected $selectionDataType = '';
  protected $selectionListType = SelectionList::class;
  protected $selectionListDataType = '';
  protected $textType = Text::class;
  protected $textDataType = '';
  protected $textListType = TextList::class;
  protected $textListDataType = '';
  protected $userType = SingleUser::class;
  protected $userDataType = '';
  protected $userListType = UserList::class;
  protected $userListDataType = '';

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setInteger(DriveactivityInteger $integer)
  {
    $this->integer = $integer;
  }
  
  public function getInteger()
  {
    return $this->integer;
  }
  
  public function setSelection(Selection $selection)
  {
    $this->selection = $selection;
  }
  
  public function getSelection()
  {
    return $this->selection;
  }
  
  public function setSelectionList(SelectionList $selectionList)
  {
    $this->selectionList = $selectionList;
  }
  
  public function getSelectionList()
  {
    return $this->selectionList;
  }
  
  public function setText(Text $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTextList(TextList $textList)
  {
    $this->textList = $textList;
  }
  
  public function getTextList()
  {
    return $this->textList;
  }
  
  public function setUser(SingleUser $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setUserList(UserList $userList)
  {
    $this->userList = $userList;
  }
  
  public function getUserList()
  {
    return $this->userList;
  }
}


class_alias(FieldValue::class, 'Google_Service_DriveActivity_FieldValue');
