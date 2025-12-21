<?php


namespace Google\Service\DriveActivity;

class Create extends \Google\Model
{
  protected $copyType = Copy::class;
  protected $copyDataType = '';
  protected $newType = DriveactivityNew::class;
  protected $newDataType = '';
  protected $uploadType = Upload::class;
  protected $uploadDataType = '';

  
  public function setCopy(Copy $copy)
  {
    $this->copy = $copy;
  }
  
  public function getCopy()
  {
    return $this->copy;
  }
  
  public function setNew(DriveactivityNew $new)
  {
    $this->new = $new;
  }
  
  public function getNew()
  {
    return $this->new;
  }
  
  public function setUpload(Upload $upload)
  {
    $this->upload = $upload;
  }
  
  public function getUpload()
  {
    return $this->upload;
  }
}


class_alias(Create::class, 'Google_Service_DriveActivity_Create');
