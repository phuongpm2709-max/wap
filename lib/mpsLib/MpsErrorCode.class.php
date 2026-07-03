<?php


class MpsErrorCode {
    /**
     * thanh cong
     */
    const ERR_SUCCESS='200';
    /***
     * he thong dang xu ly giao dich hoac giao dich ko co ket qua tra ve
     */
    const ERR_PROCESSING='98';
    
    /**
     * loi khi goi api ngoai he thong (truong hop da tru tien thanh cong)
     */
    const ERR_EXCEPTION_WHEN_CALL_API='101';
    /**
     * Loi khi goi charging khong thanh cong
     */
    const ERR_EXCEPTION_WHEN_CALL_CHARGING_API = '94';
    /**
     * Loi khi goi lay so mobile
     */
    const ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API = '95';
    /**
     * Giao dich da tru tien thanh cong, dang doi lay link
     */
    const ERR_WAITING_FOR_CP_LINK = '299';

    /**
     * Giao dich khong hop le
     */
    const ERR_TRANSACTION_INVALID = '102';

    /**
     * CP khong hop le
     */
    const ERR_CP_INVALID = '103';

    const ERR_CHARGING_SUCCESS = '0';    

    
}
