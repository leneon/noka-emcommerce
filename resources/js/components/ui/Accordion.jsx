import { forwardRef } from 'react';
import * as AccordionPrimitive from '@radix-ui/react-accordion';

const Accordion = AccordionPrimitive.Root;
const AccordionItem = AccordionPrimitive.Item;

const AccordionTrigger = forwardRef(({ className, ...props }, ref) => (
  <AccordionPrimitive.Trigger ref={ref} className={className} {...props} />
));
AccordionTrigger.displayName = 'AccordionTrigger';

const AccordionContent = forwardRef(({ className, children, ...props }, ref) => (
  <AccordionPrimitive.Content ref={ref} className={className} {...props}>
    <div>{children}</div>
  </AccordionPrimitive.Content>
));
AccordionContent.displayName = 'AccordionContent';

export { Accordion, AccordionItem, AccordionTrigger, AccordionContent };
