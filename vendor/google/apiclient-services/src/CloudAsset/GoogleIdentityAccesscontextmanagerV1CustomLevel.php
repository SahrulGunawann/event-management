<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1CustomLevel extends \Google\Model
{
  protected $exprType = Expr::class;
  protected $exprDataType = '';

  
  public function setExpr(Expr $expr)
  {
    $this->expr = $expr;
  }
  
  public function getExpr()
  {
    return $this->expr;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1CustomLevel::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1CustomLevel');
