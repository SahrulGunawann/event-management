<?php


namespace Google\Service\AndroidPublisher;

class ImagesDeleteAllResponse extends \Google\Collection
{
  protected $collection_key = 'deleted';
  protected $deletedType = Image::class;
  protected $deletedDataType = 'array';

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
}


class_alias(ImagesDeleteAllResponse::class, 'Google_Service_AndroidPublisher_ImagesDeleteAllResponse');
