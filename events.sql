--------------------------------------------------------
--  File created - Friday-January-23-2026   
--------------------------------------------------------
--------------------------------------------------------
--  DDL for Table EVENTS
--------------------------------------------------------

  CREATE TABLE "SWCS"."EVENTS" 
   (	"EVENT_ID" NUMBER GENERATED ALWAYS AS IDENTITY MINVALUE 1 MAXVALUE 9999999999999999999999999999 INCREMENT BY 1 START WITH 1 CACHE 20 NOORDER  NOCYCLE  NOKEEP  NOSCALE , 
	"EVENT_NAME" VARCHAR2(100 BYTE), 
	"EVENT_DATE" DATE, 
	"VENUE" VARCHAR2(100 BYTE), 
	"START_TIME" VARCHAR2(10 BYTE), 
	"END_TIME" VARCHAR2(10 BYTE), 
	"CAPACITY" NUMBER, 
	"EVENT_DESCP" VARCHAR2(500 BYTE), 
	"EVENT_DETAILS" VARCHAR2(500 BYTE)
   ) SEGMENT CREATION IMMEDIATE 
  PCTFREE 10 PCTUSED 40 INITRANS 1 MAXTRANS 255 
 NOCOMPRESS LOGGING
  STORAGE(INITIAL 65536 NEXT 1048576 MINEXTENTS 1 MAXEXTENTS 2147483645
  PCTINCREASE 0 FREELISTS 1 FREELIST GROUPS 1
  BUFFER_POOL DEFAULT FLASH_CACHE DEFAULT CELL_FLASH_CACHE DEFAULT)
  TABLESPACE "USERS" ;
REM INSERTING into SWCS.EVENTS
SET DEFINE OFF;
Insert into SWCS.EVENTS (EVENT_ID,EVENT_NAME,EVENT_DATE,VENUE,START_TIME,END_TIME,CAPACITY,EVENT_DESCP,EVENT_DETAILS) values (1,'Coding Contest',to_date('29-01-26','DD-MM-RR'),'Lab 1',null,null,null,'To provide hands-on experience that improves core coding abilities, algorithmic thinking, logical reasoning, and debugging techniques beyond theoretical classroom knowledge.',null);
Insert into SWCS.EVENTS (EVENT_ID,EVENT_NAME,EVENT_DATE,VENUE,START_TIME,END_TIME,CAPACITY,EVENT_DESCP,EVENT_DETAILS) values (2,'Hackathon',to_date('30-01-26','DD-MM-RR'),'Auditorium','20:08','23:08',5453,'to provide an intensive, collaborative, and time-bound platform for students to solve real-world problems through technology, innovation, and teamwork',null);
Insert into SWCS.EVENTS (EVENT_ID,EVENT_NAME,EVENT_DATE,VENUE,START_TIME,END_TIME,CAPACITY,EVENT_DESCP,EVENT_DETAILS) values (3,'Paper Presentation',to_date('31-01-26','DD-MM-RR'),'Seminar Hall','15:07','22:07',0,'To share research, develop technical articulation, and promote innovation.',null);
Insert into SWCS.EVENTS (EVENT_ID,EVENT_NAME,EVENT_DATE,VENUE,START_TIME,END_TIME,CAPACITY,EVENT_DESCP,EVENT_DETAILS) values (21,'Joynify',to_date('23-01-26','DD-MM-RR'),'College Audotorium','10:11','18:12',150,'Join us for the grand launch of Joynify, our brand new event registration platform!The evening will feature live performances.',null);
--------------------------------------------------------
--  DDL for Index SYS_C008246
--------------------------------------------------------

  CREATE UNIQUE INDEX "SWCS"."SYS_C008246" ON "SWCS"."EVENTS" ("EVENT_ID") 
  PCTFREE 10 INITRANS 2 MAXTRANS 255 COMPUTE STATISTICS 
  STORAGE(INITIAL 65536 NEXT 1048576 MINEXTENTS 1 MAXEXTENTS 2147483645
  PCTINCREASE 0 FREELISTS 1 FREELIST GROUPS 1
  BUFFER_POOL DEFAULT FLASH_CACHE DEFAULT CELL_FLASH_CACHE DEFAULT)
  TABLESPACE "USERS" ;
--------------------------------------------------------
--  Constraints for Table EVENTS
--------------------------------------------------------

  ALTER TABLE "SWCS"."EVENTS" MODIFY ("EVENT_ID" NOT NULL ENABLE);
  ALTER TABLE "SWCS"."EVENTS" ADD PRIMARY KEY ("EVENT_ID")
  USING INDEX PCTFREE 10 INITRANS 2 MAXTRANS 255 COMPUTE STATISTICS 
  STORAGE(INITIAL 65536 NEXT 1048576 MINEXTENTS 1 MAXEXTENTS 2147483645
  PCTINCREASE 0 FREELISTS 1 FREELIST GROUPS 1
  BUFFER_POOL DEFAULT FLASH_CACHE DEFAULT CELL_FLASH_CACHE DEFAULT)
  TABLESPACE "USERS"  ENABLE;