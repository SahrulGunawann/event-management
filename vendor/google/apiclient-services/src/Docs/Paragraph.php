<?php


namespace Google\Service\Docs;

class Paragraph extends \Google\Collection
{
  protected $collection_key = 'positionedObjectIds';
  protected $bulletType = Bullet::class;
  protected $bulletDataType = '';
  protected $elementsType = ParagraphElement::class;
  protected $elementsDataType = 'array';
  protected $paragraphStyleType = ParagraphStyle::class;
  protected $paragraphStyleDataType = '';
  
  public $positionedObjectIds;
  protected $suggestedBulletChangesType = SuggestedBullet::class;
  protected $suggestedBulletChangesDataType = 'map';
  protected $suggestedParagraphStyleChangesType = SuggestedParagraphStyle::class;
  protected $suggestedParagraphStyleChangesDataType = 'map';
  protected $suggestedPositionedObjectIdsType = ObjectReferences::class;
  protected $suggestedPositionedObjectIdsDataType = 'map';

  
  public function setBullet(Bullet $bullet)
  {
    $this->bullet = $bullet;
  }
  
  public function getBullet()
  {
    return $this->bullet;
  }
  
  public function setElements($elements)
  {
    $this->elements = $elements;
  }
  
  public function getElements()
  {
    return $this->elements;
  }
  
  public function setParagraphStyle(ParagraphStyle $paragraphStyle)
  {
    $this->paragraphStyle = $paragraphStyle;
  }
  
  public function getParagraphStyle()
  {
    return $this->paragraphStyle;
  }
  
  public function setPositionedObjectIds($positionedObjectIds)
  {
    $this->positionedObjectIds = $positionedObjectIds;
  }
  
  public function getPositionedObjectIds()
  {
    return $this->positionedObjectIds;
  }
  
  public function setSuggestedBulletChanges($suggestedBulletChanges)
  {
    $this->suggestedBulletChanges = $suggestedBulletChanges;
  }
  
  public function getSuggestedBulletChanges()
  {
    return $this->suggestedBulletChanges;
  }
  
  public function setSuggestedParagraphStyleChanges($suggestedParagraphStyleChanges)
  {
    $this->suggestedParagraphStyleChanges = $suggestedParagraphStyleChanges;
  }
  
  public function getSuggestedParagraphStyleChanges()
  {
    return $this->suggestedParagraphStyleChanges;
  }
  
  public function setSuggestedPositionedObjectIds($suggestedPositionedObjectIds)
  {
    $this->suggestedPositionedObjectIds = $suggestedPositionedObjectIds;
  }
  
  public function getSuggestedPositionedObjectIds()
  {
    return $this->suggestedPositionedObjectIds;
  }
}


class_alias(Paragraph::class, 'Google_Service_Docs_Paragraph');
