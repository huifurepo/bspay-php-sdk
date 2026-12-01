<?php

namespace BsPaySdk\request;

use BsPaySdk\enums\FunctionCodeEnum;

/**
 * 支付宝分期前置营销接口
 *
 * @author sdk-generator
 * @Description
 */
class V3MarketingPreQueryRequest extends BaseRequest
{

    /**
     * 汇付商户号
     */
    private $huifuId;
    /**
     * 请求日期
     */
    private $reqDate;
    /**
     * 请求流水号
     */
    private $reqSeqId;
    /**
     * 订单金额
     */
    private $transAmt;
    /**
     * 二级商户号
     */
    private $subMerId;
    /**
     * 支付宝用户ID
     */
    private $buyerId;

    public function getFunctionCode() {
        return FunctionCodeEnum::$V3_MARKETING_PRE_QUERY;
    }


    public function getHuifuId() {
        return $this->huifuId;
    }

    public function setHuifuId($huifuId) {
        $this->huifuId = $huifuId;
    }

    public function getReqDate() {
        return $this->reqDate;
    }

    public function setReqDate($reqDate) {
        $this->reqDate = $reqDate;
    }

    public function getReqSeqId() {
        return $this->reqSeqId;
    }

    public function setReqSeqId($reqSeqId) {
        $this->reqSeqId = $reqSeqId;
    }

    public function getTransAmt() {
        return $this->transAmt;
    }

    public function setTransAmt($transAmt) {
        $this->transAmt = $transAmt;
    }

    public function getSubMerId() {
        return $this->subMerId;
    }

    public function setSubMerId($subMerId) {
        $this->subMerId = $subMerId;
    }

    public function getBuyerId() {
        return $this->buyerId;
    }

    public function setBuyerId($buyerId) {
        $this->buyerId = $buyerId;
    }

}
