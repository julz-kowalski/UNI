import java.awt.BorderLayout;
import java.awt.Color;

import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;

import javax.swing.BorderFactory;
import javax.swing.Box;
import javax.swing.BoxLayout;
import javax.swing.JButton;
import javax.swing.JLabel;
import javax.swing.JPanel;
import javax.swing.JTextField;






public class input extends JPanel implements ActionListener{
    private static JTextField NameIn;
    private static JTextField CodeIn;
    private static JTextField DurationIn;
    private static JTextField InstructorIn;
    private static JTextField IDIn;

    JButton btnadd;
    JButton btndelete;
    JButton btnupdate;
    JButton btnlist;
    public input(){
        NameIn = new JTextField(10);
        CodeIn = new JTextField(10);
        DurationIn = new JTextField(2);
        InstructorIn = new JTextField(10);
        IDIn = new JTextField(10);

        JLabel IdLabel = new JLabel("ID: ");
        JLabel NameLabel = new JLabel("Name:");
        JLabel CodeLabel = new JLabel("Code:");
        JLabel DurationLabel = new JLabel("Duration:");
        JLabel InstructorLabel = new JLabel("Instructor:");

        btnadd = new JButton("add");
        btnlist = new JButton("list");
        btnupdate = new JButton("update");
        btndelete = new JButton("delete");

        btnadd.addActionListener(this);
        btnlist.addActionListener(this);
        btnupdate.addActionListener(this);
        btndelete.addActionListener(this);

        Box box = new Box(BoxLayout.Y_AXIS);
        box.setBorder(BorderFactory.createLineBorder(Color.DARK_GRAY, 2));
        box.add(new JLabel("Modify The Database:"));

        box.add(IdLabel);
        box.add(IDIn);

        box.add(NameLabel);
        box.add(NameIn);

        box.add(CodeLabel);
        box.add(CodeIn);

        box.add(DurationLabel);
        box.add(DurationIn);

        box.add(InstructorLabel);
        box.add(InstructorIn);

        add(btnadd, BorderLayout.NORTH);
        add(btnupdate, BorderLayout.NORTH);
        add(btndelete, BorderLayout.NORTH);
        add(box, BorderLayout.CENTER);

    }

        @Override
	public void actionPerformed(ActionEvent e) {
		Object source = e.getSource();
		if (source == btnadd) {
		Integer.parseInt(CodeIn.getText());
		NameIn.getText();
		Integer.parseInt(DurationIn.getText());
		InstructorIn.getText();
		CourseInventory.addCourse(new Course(Integer.parseInt(CodeIn.getText()),
		NameIn.getText(),
		Integer.parseInt(DurationIn.getText()),
		InstructorIn.getText()));
		}
		if (source == btndelete) {
		Integer.parseInt(IDIn.getText());
			CourseInventory.removeCourse(Integer.parseInt(IDIn.getText()));
		}
		if(source == btnupdate){
		Integer.parseInt(IDIn.getText());
		Integer.parseInt(CodeIn.getText());
		NameIn.getText();
		Integer.parseInt(DurationIn.getText());
		InstructorIn.getText();
		CourseInventory.updateCourse(Integer.parseInt(IDIn.getText()), new Course(Integer.parseInt(CodeIn.getText()),
		    NameIn.getText(),
			Integer.parseInt(DurationIn.getText()),
			InstructorIn.getText()));
		}
	}
}
